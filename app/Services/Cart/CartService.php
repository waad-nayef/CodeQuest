<?php

namespace App\Services\Cart;

use App\Models\CartItem;

class CartService
{
    public function addCourse(int $userId, int $courseId): void
    {
        CartItem::firstOrCreate([
            'user_id' => $userId,
            'course_id' => $courseId,
        ]);
    }

    public function removeCartItem(int $userId, CartItem $cartItem): void
    {
        if ($cartItem->user_id !== $userId) {
            abort(403);
        }

        $cartItem->delete();
    }
}

