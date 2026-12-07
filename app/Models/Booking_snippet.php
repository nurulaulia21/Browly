<?php

// Tambahkan relasi berikut ke dalam class Booking (app/Models/Booking.php)

public function messages()
{
    return $this->hasMany(Message::class);
}

public function unreadMessages()
{
    return $this->hasMany(Message::class)
                ->where('sender_id', '!=', auth()->id())
                ->where('is_read', false);
}
