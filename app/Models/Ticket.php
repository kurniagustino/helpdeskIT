<?php

namespace App\Models;

use daacreators\CreatorsTicketing\Models\Ticket as BaseTicket;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends BaseTicket
{
    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['requester_name'];

    /**
     * Get the requester name from either the user relationship or custom fields.
     * This accessor provides a unified way to get the requester name regardless
     * of whether the ticket was created by an authenticated user or a guest.
     *
     * @return string|null
     */
    public function getRequesterNameAttribute(): ?string
    {
        // If ticket has a user_id, get the name from the user relationship
        if ($this->user_id && $this->relationLoaded('user') && $this->user) {
            return $this->user->name;
        }
        
        // Otherwise, get the name from custom_fields->nama_pelapor
        if ($this->custom_fields && isset($this->custom_fields['nama_pelapor'])) {
            return $this->custom_fields['nama_pelapor'];
        }
        
        return null;
    }

    /**
     * Override the user relationship to handle it as requester.
     * This ensures compatibility with the vendor package.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(config('creators-ticketing.user_model'), 'user_id');
    }

    /**
     * Get the requester relationship (alias for user).
     * Override to provide custom behavior for guest tickets.
     */
    public function requester(): BelongsTo
    {
        return $this->user();
    }

    /**
     * Boot the model and set up event listeners.
     */
    protected static function booted()
    {
        parent::booted();

        // When retrieving a ticket, if user_id is null, set a virtual user
        static::retrieved(function ($ticket) {
            if (!$ticket->user_id && !$ticket->relationLoaded('user')) {
                // Create a mock user object for display purposes
                $mockUser = new \stdClass();
                $mockUser->id = null;
                $mockUser->name = $ticket->custom_fields['nama_pelapor'] ?? 'Guest';
                $mockUser->email = null;
                
                // Set the relation
                $ticket->setRelation('user', $mockUser);
            }
        });
    }
}
