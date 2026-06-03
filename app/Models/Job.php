<?php

namespace App\Models;

use Database\Factories\JobFactory;
use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int|null $employer_id
 * @property string $title
 * @property string $description
 * @property int $salary
 * @property string $location
 * @property string $category
 * @property string $experience
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Employer|null $employer
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\JobApplication> $jobApplications
 * @property-read int|null $job_applications_count
 * @method static Builder<static>|Job category(?string $category)
 * @method static Builder<static>|Job experience(?string $experience)
 * @method static \Database\Factories\JobFactory factory($count = null, $state = [])
 * @method static Builder<static>|Job newModelQuery()
 * @method static Builder<static>|Job newQuery()
 * @method static Builder<static>|Job query()
 * @method static Builder<static>|Job salaryRange(?int $from, ?int $to)
 * @method static Builder<static>|Job title(?string $title)
 * @method static Builder<static>|Job whereCategory($value)
 * @method static Builder<static>|Job whereCreatedAt($value)
 * @method static Builder<static>|Job whereDescription($value)
 * @method static Builder<static>|Job whereEmployerId($value)
 * @method static Builder<static>|Job whereExperience($value)
 * @method static Builder<static>|Job whereId($value)
 * @method static Builder<static>|Job whereLocation($value)
 * @method static Builder<static>|Job whereSalary($value)
 * @method static Builder<static>|Job whereTitle($value)
 * @method static Builder<static>|Job whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Job extends Model
{
    /** @use HasFactory<JobFactory> */
    use HasFactory;
    use SoftDeletes;
    protected $table = 'offered_jobs';
    public static array $experience = ['junior', 'middle', 'senior'];
    public static array $categories = ['DevOps', 'Backend', 'Frontend', 'SEO'];

    protected $fillable = ['title', 'description', 'salary', 'experience', 'category', 'location'];

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function hasUserApplied(User|int|Authenticatable $user): bool
    {
        return $this->where('id', $this->id)
            ->whereHas(
                'jobApplications',
                fn ($query) => $query->where('user_id', '=', $user->id ?? $user)
            )->exists();
    }

    #[Scope]
    protected function salaryRange(Builder $query, ?int $from, ?int $to): void
    {
        $query
            ->when($from, fn ($q) =>
            $q->where('salary', '>=', $from)
            )
            ->when($to, fn ($q) =>
            $q->where('salary', '<=', $to)
        );
    }

    #[Scope]
    protected function title(Builder $query, ?string $title): void
    {
        $query->where('title', 'LIKE', '%' . $title . '%')
            ->orWhere('description', 'LIKE', '%' . $title . '%')
            ->orWhere('location', 'LIKE', '%' . $title . '%')
            ->orWhere('experience', 'LIKE', '%' . $title . '%')
            ->orWhereHas('employer', fn($q) =>
              $q->where( 'company_name', 'LIKE', '%' . $title . '%'));
    }

    #[Scope]
    protected function experience(Builder $query, ?string $experience): void
    {
        $query->when($experience, fn ($q) =>
        $q->where('experience', $experience));
    }

    #[Scope]
    protected function category(Builder $query, ?string $category): void
    {
        $query->when($category, fn ($q) =>
        $q->where('category', $category));
    }

}
