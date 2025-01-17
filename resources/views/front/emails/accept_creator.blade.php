<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
</head>
<body>
<p> Dear <b>{{ $name }}</b>,</p>
<p>تم قبولك كصانع محتوى بنجاح. يمكنك تسجيل الدخول الآن </p>
<a href="{{ route('show.login') }}" style="display: inline-block; padding: 10px 15px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px;">
    تسجيل الدخول
</a>
<p>thank you!</p>
</body>
</html>
