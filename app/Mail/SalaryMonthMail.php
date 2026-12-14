<?php

namespace App\Mail;

use App\Models\Employee;
use App\Models\SalaryMonth;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SalaryMonthMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Employee $employee,
        public SalaryMonth $salaryMonth,
        public float $amount,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'مرتب شهر ' . $this->salaryMonth->month_name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.salary');
    }
}