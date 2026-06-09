import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'PostWidget.dart';
import 'new_post_page.dart';
import 'UsersListPage.dart';
import 'EditProfilePage.dart';
import 'login.dart';

class FeedPage extends StatefulWidget {
  final int userId;

  const FeedPage({super.key, required this.userId});

  @override
  _FeedPageState createState() => _FeedPageState();
}

class _FeedPageState extends State<FeedPage> {
  List<Map<String, dynamic>> posts = [];
  String _username = "Loading...";
  String? _profileImageUrl;
  late int _userId;

  @override
  void initState() {
    super.initState();
    _userId = widget.userId;
    _fetchPosts();
    _loadUserProfile();
  }

  Future<void> _loadUserProfile() async {
    try {
      final response = await http.get(Uri.parse('http://10.0.2.2/get_user_profile.php?userId=$_userId'));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);

        setState(() {
          _username = data['username'] ?? 'Unknown User';
          _profileImageUrl = data['profile_image'] != null
              ? 'http://10.0.2.2/${data['profile_image']}'
              : null;
        });
      } else {
        debugPrint('Failed to load profile. Status code: ${response.statusCode}');
      }
    } catch (e) {
      debugPrint('Error loading profile: $e');
    }
  }

  Future<void> _fetchPosts() async {
    try {
      final response = await http.get(Uri.parse('http://10.0.2.2/fetch_posts.php'));
      if (response.statusCode == 200) {
        setState(() {
          posts = List<Map<String, dynamic>>.from(json.decode(response.body));
        });
      } else {
        debugPrint('Failed to load posts');
      }
    } catch (e) {
      debugPrint('Error: $e');
    }
  }

  Future<void> _addNewPost(String content, dynamic image) async {
    try {
      var request = http.MultipartRequest('POST', Uri.parse('http://10.0.2.2/upload_post.php'));
      request.fields['content'] = content;

      if (image != null) {
        request.files.add(await http.MultipartFile.fromPath('image', image.path));
      }

      final response = await request.send();

      if (response.statusCode == 200) {
        final responseData = await http.Response.fromStream(response);
        final newPost = json.decode(responseData.body);
        
        // แสดงโพสต์ใหม่โดยไม่ต้องรีเฟรชหน้า
        setState(() {
          posts.insert(0, {
            'username': _username,
            'content': newPost['content'],
            'image_url': newPost['image_url'] != null ? 'http://10.0.2.2/${newPost['image_url']}' : null,
            'created_at': newPost['created_at'],
            'likes': 0,
            'comments': 0,
          }); 
        });
      } else {
        debugPrint('Failed to add post');
      }
    } catch (e) {
      debugPrint('Error: $e');
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.grey[100], // พื้นหลังที่สว่างขึ้น
      appBar: AppBar(
        backgroundColor: Colors.blueAccent, // เปลี่ยนสี AppBar
        elevation: 0, // ลบเงา AppBar
        title: Text(
          'Feed',
          style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold), // สไตล์หัวข้อ
        ),
        leading: IconButton(
          icon: const Icon(Icons.chat, color: Colors.white), // เปลี่ยนไอคอนแชทเป็นสีขาว
          onPressed: () {
            Navigator.push(
              context,
              MaterialPageRoute(
                builder: (context) => UsersListPage(
                  loggedInUserId: _userId, 
                  loggedInUsername: _username,
                ),
              ),
            );
          },
        ),
        actions: [
          GestureDetector(
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => EditProfilePage(userId: _userId)),
              );
            },
            child: Row(
              children: [
                CircleAvatar(
                  backgroundImage: _profileImageUrl != null && _profileImageUrl!.isNotEmpty
                      ? NetworkImage(_profileImageUrl!) as ImageProvider<Object>
                      : const AssetImage('assets/default_profile.png'),
                  radius: 18,
                ),
                const SizedBox(width: 10),
                Text(
                  _username,
                  style: const TextStyle(color: Colors.white), // เปลี่ยนสีข้อความเป็นสีขาว
                ),
                const SizedBox(width: 10),
              ],
            ),
          ),
          IconButton(
            icon: const Icon(Icons.logout, color: Colors.white), // เปลี่ยนไอคอนเป็นสีขาว
            onPressed: () {
              Navigator.pushReplacement(
                context,
                MaterialPageRoute(builder: (context) => const LoginPage()),
              );
            },
          ),
        ],
      ),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(8.0),
            child: ElevatedButton.icon(
              onPressed: () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (context) => NewPostPage(onPostCreated: _addNewPost)),
                );
              },
              icon: const Icon(Icons.add, color: Colors.white), // เปลี่ยนสีไอคอน
              label: const Text('Create New Post', style: TextStyle(color: Colors.white)), // เปลี่ยนสีข้อความ
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.blueAccent, // ปรับสีปุ่ม
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(20), // มุมโค้งมน
                ),
                padding: const EdgeInsets.symmetric(vertical: 15, horizontal: 20), // เพิ่มพื้นที่ภายในปุ่ม
              ),
            ),
          ),
          Expanded(
            child: posts.isEmpty
                ? Center(
                    child: const Text(
                      'No posts available',
                      style: TextStyle(color: Colors.grey, fontSize: 16),
                    ),
                  )
                : ListView.builder(
                    itemCount: posts.length,
                    itemBuilder: (context, index) {
                      return Card(
                        margin: const EdgeInsets.symmetric(vertical: 8.0, horizontal: 16.0), // เพิ่ม margin
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(10), // ทำมุมการ์ดโค้งมน
                        ),
                        child: PostWidget(
                          username: posts[index]['username'] ?? 'Unknown User',
                          content: posts[index]['content'] ?? '',
                          imageUrl: posts[index]['image_url'] != null
                              ? 'http://10.0.2.2/${posts[index]['image_url']}'
                              : null,
                          createdAt: posts[index]['created_at'] ?? 'Unknown Date',
                          likes: 0, // ลบ likes
                          comments: 0, // ลบ comments
                        ),
                      );
                    },
                  ),
          ),
        ],
      ),
    );
  }
}
