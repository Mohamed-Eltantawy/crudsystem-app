<div dir="rtl" style="font-family: Tahoma, Arial, sans-serif; line-height: 1.8">
    <p>مرحباً {{ $employee->name }}،</p>
    <p>
        مرتبك عن شهر <strong>{{ $salaryMonth->month_name }}</strong>
        هو: <strong>{{ number_format($amount, 2) }}</strong> جنيه.
    </p>
    <p>مع تحيات إدارة شئون العاملين.</p>
</div>