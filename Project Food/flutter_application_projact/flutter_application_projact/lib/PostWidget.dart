import 'package:flutter/material.dart';

class PostWidget extends StatelessWidget {
  final String username;
  final String content;
  final String? imageUrl; // ใช้สำหรับแสดงรูปภาพจาก URL
  final String createdAt; // เวลาที่โพสต์ถูกสร้าง
  final int likes; // จำนวนการถูกใจ
  final int comments; // จำนวนความคิดเห็น

  const PostWidget({
    required this.username,
    required this.content,
    this.imageUrl,
    required this.createdAt,
    this.likes = 0,
    this.comments = 0,
    super.key,
  });

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: const EdgeInsets.symmetric(vertical: 10, horizontal: 16), // กำหนดมาร์จิ้น
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12), // ทำมุมการ์ดโค้งมน
      ),
      elevation: 5, // เพิ่มเงาให้การ์ด
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // ชื่อผู้ใช้
            Text(
              username,
              style: const TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 16, // ปรับขนาดฟอนต์
              ),
            ),
            const SizedBox(height: 8),
            
            // ข้อความโพสต์
            Text(
              content,
              style: const TextStyle(fontSize: 14), // ปรับขนาดฟอนต์
            ),
            const SizedBox(height: 8),

            // แสดงรูปภาพถ้ามี
            if (imageUrl != null && imageUrl!.isNotEmpty)
              Padding(
                padding: const EdgeInsets.only(top: 10.0),
                child: Image.network(
                  imageUrl!,
                  errorBuilder: (context, error, stackTrace) {
                    // แสดง placeholder เมื่อโหลดรูปไม่ได้
                    return Image.asset('assets/placeholder.png', height: 150, fit: BoxFit.cover); 
                  },
                  loadingBuilder: (context, child, loadingProgress) {
                    if (loadingProgress == null) {
                      return child; // แสดงภาพเมื่อโหลดเสร็จ
                    } else {
                      return const Center(
                        child: CircularProgressIndicator(), // แสดงตัวโหลดขณะกำลังดึงรูปภาพ
                      );
                    }
                  },
                  fit: BoxFit.fitWidth, // ปรับขนาดรูปให้เต็มความกว้าง
                ),
              ),
            const SizedBox(height: 10),

            // แสดงเวลาที่โพสต์
            Text(
              'Posted on: $createdAt',
              style: const TextStyle(color: Colors.grey, fontSize: 12),
            ),
            const SizedBox(height: 10),

            // แสดงจำนวนการถูกใจและความคิดเห็น
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  '$likes likes',
                  style: const TextStyle(color: Colors.blueGrey, fontSize: 12),
                ),
                Text(
                  '$comments comments',
                  style: const TextStyle(color: Colors.blueGrey, fontSize: 12),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}
