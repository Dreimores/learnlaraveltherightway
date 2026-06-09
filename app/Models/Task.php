<?php

namespace App\Models;

use Override;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property string $uuid
 * @property int $user_id
 * @property int|null $category_id
 * @property string $title
 * @property string|null $description
 * @property bool $is_recurring
 * @property Carbon|null $task_date
 * @property Carbon|null $completed_at
 * @property bool|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Category|null $categoty
 * @property-read User $user
 * @method static Builder<static>|Task newModelQuery()
 * @method static Builder<static>|Task newQuery()
 * @method static Builder<static>|Task query()
 * @method static Builder<static>|Task whereCategoryId($value)
 * @method static Builder<static>|Task whereCompletedAt($value)
 * @method static Builder<static>|Task whereCreatedAt($value)
 * @method static Builder<static>|Task whereDescription($value)
 * @method static Builder<static>|Task whereId($value)
 * @method static Builder<static>|Task whereIsRecurring($value)
 * @method static Builder<static>|Task whereTaskDate($value)
 * @method static Builder<static>|Task whereTitle($value)
 * @method static Builder<static>|Task whereUpdatedAt($value)
 * @method static Builder<static>|Task whereUserId($value)
 * @method static Builder<static>|Task whereUuid($value)
 * @mixin \Eloquent
 */
#[Fillable(['title','description','category_id','task_date'])]
class Task extends Model
{
  use HasUuids, HasFactory;

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  public function casts(): array
  {
    return [
      'is_recurring' => 'boolean',
      'completed_at' => 'datetime',
      'task_date'    => 'datetime',
      'created_at'   => 'boolean'
    ];
  }

  #[Override]
  public function getRouteKeyName()
  {
    return 'uuid';
  }

  #[Override]
  public function uniqueIds()
  {
    return ['uuid'];
  }

  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  public function categoty(): BelongsTo
  {
    return $this->belongsTo(Category::class);
  }
}
