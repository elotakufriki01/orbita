<?php

namespace Tests\Feature;

use App\Models\PlaceFavorite;
use App\Models\PlaceReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInteractionRestrictionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_publish_a_review(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->postJson(route('places.reviews.store'), [
            'place_key' => 'parque-del-perro',
            'place_name' => 'Parque del Perro',
            'rating' => 5,
            'comment' => 'Comentario de administrador',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('place_reviews', 0);
    }

    public function test_admin_cannot_save_a_favorite(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->postJson(route('places.favorites.toggle'), [
            'place_key' => 'parque-del-perro',
            'place_name' => 'Parque del Perro',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('place_favorites', 0);
    }

    public function test_regular_user_can_publish_a_review_and_save_a_favorite(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->postJson(route('places.reviews.store'), [
            'place_key' => 'parque-del-perro',
            'place_name' => 'Parque del Perro',
            'rating' => 4,
            'comment' => 'Buen sitio',
        ])->assertCreated();

        $this->actingAs($user)->postJson(route('places.favorites.toggle'), [
            'place_key' => 'parque-del-perro',
            'place_name' => 'Parque del Perro',
        ])->assertOk()->assertJson(['is_favorite' => true]);

        $this->assertDatabaseHas('place_reviews', [
            'user_id' => $user->id,
            'rating' => 4,
        ]);
        $this->assertDatabaseHas('place_favorites', [
            'user_id' => $user->id,
        ]);
    }

    public function test_interaction_payload_marks_admins_as_unable_to_interact(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($admin)
            ->getJson(route('places.interactions.show', ['place_key' => 'parque-del-perro']))
            ->assertOk()
            ->assertJson(['can_interact' => false]);

        $this->actingAs($user)
            ->getJson(route('places.interactions.show', ['place_key' => 'parque-del-perro']))
            ->assertOk()
            ->assertJson(['can_interact' => true]);
    }

    public function test_guest_can_see_reviews_and_ratings(): void
    {
        $user = User::factory()->create(['name' => 'Ana Cali']);

        PlaceReview::create([
            'user_id' => $user->id,
            'place_key' => 'parque-del-perro',
            'place_name' => 'Parque del Perro',
            'rating' => 4,
            'comment' => 'Muy tranquilo',
        ]);

        $response = $this->getJson(route('places.interactions.show', ['place_key' => 'parque-del-perro']))
            ->assertOk()
            ->assertJsonPath('reviews_count', 1)
            ->assertJsonPath('can_interact', false)
            ->assertJsonPath('my_review', null)
            ->assertJsonFragment([
                'user_name' => 'Ana Cali',
                'rating' => 4,
                'comment' => 'Muy tranquilo',
                'is_mine' => false,
                'can_delete' => false,
            ]);

        $this->assertSame(4.0, (float) $response->json('average_rating'));
    }

    public function test_user_can_delete_own_review(): void
    {
        $user = User::factory()->create();
        $review = PlaceReview::create([
            'user_id' => $user->id,
            'place_key' => 'parque-del-perro',
            'place_name' => 'Parque del Perro',
            'rating' => 4,
            'comment' => 'Mi reseña',
        ]);

        $this->actingAs($user)
            ->deleteJson(route('places.reviews.destroy', $review))
            ->assertOk()
            ->assertJson([
                'reviews_count' => 0,
                'my_review' => null,
                'message' => 'Reseña eliminada.',
            ]);

        $this->assertDatabaseMissing('place_reviews', ['id' => $review->id]);
    }

    public function test_user_cannot_delete_another_users_review(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $review = PlaceReview::create([
            'user_id' => $owner->id,
            'place_key' => 'parque-del-perro',
            'place_name' => 'Parque del Perro',
            'rating' => 5,
        ]);

        $this->actingAs($other)
            ->deleteJson(route('places.reviews.destroy', $review))
            ->assertForbidden();

        $this->assertDatabaseHas('place_reviews', ['id' => $review->id]);
    }

    public function test_favorites_endpoint_lists_saved_places(): void
    {
        $user = User::factory()->create();
        PlaceFavorite::create([
            'user_id' => $user->id,
            'place_key' => 'parque-del-perro',
            'place_name' => 'Parque del Perro',
        ]);

        $this->actingAs($user)
            ->getJson(route('places.favorites.index'))
            ->assertOk()
            ->assertJsonFragment([
                'place_key' => 'parque-del-perro',
                'place_name' => 'Parque del Perro',
            ]);
    }
}
