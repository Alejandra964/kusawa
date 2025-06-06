<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PostQueryMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $title;
    public $description;
    public $forklift;
    public $operator;
    public function __construct($title, $description, $forklift,$operator)
    {
        // dd($forklift);
        $this->title = $title;
        $this->description = $description;
        $this->forklift = $forklift;
        $this->operator = $operator;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Post Query: ' . $this->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.PostQueryMail',
            with: [
                'title' => $this->title,
                'description' => $this->description,
                'forklift' => $this->forklift->toArray(),
                'operator' => $this->operator->toArray(),
            ]
        );
    }
}