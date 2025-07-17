<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property int $product_id
 * @property string $state
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User_product newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User_product newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User_product query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User_product whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User_product whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User_product whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User_product whereState($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User_product whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User_product whereUserId($value)
 * @mixin \Eloquent
 */
class User_product extends Model
{
    //
}
