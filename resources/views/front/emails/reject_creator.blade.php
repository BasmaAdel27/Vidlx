<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; background-color: #f9f9f9; color: #333; padding: 20px;">
<p>Dear <b>{{ $name }}</b>,</p>
<p>نأسف لإبلاغك بأن طلبك كصانع محتوى قد تم رفضه. نرجو منك مراجعة الأسباب أدناه</p>

<p style="font-weight: bold; color: #d9534f;">السبب:</p>
<p style="background-color: #f8d7da; padding: 10px; border-radius: 5px; color: #721c24;">
    {{ $reason }}
</p>

<p>إذا كنت تعتقد أن هذا القرار غير صحيح أو لديك استفسارات، يرجى التواصل معنا عبر البريد الإلكتروني.</p>

<p>شكراً لتفهمك، ونتمنى لك كل التوفيق.</p>

<p>مع أطيب التحيات،</p>
<p>فريق الدعم</p>
</body>
</html>
