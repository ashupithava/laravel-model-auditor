<?php

namespace ashupithava\ModelAuditor\Tests\Feature;

use Illuminate\Database\Eloquent\Model;
use Orchestra\Testbench\TestCase;
use ashupithava\ModelAuditor\Concerns\Auditable;
use ashupithava\ModelAuditor\Facades\Auditor;
use ashupithava\ModelAuditor\Models\Audit;
use ashupithava\ModelAuditor\ModelAuditorServiceProvider;

// Minimal in-memory model used only in tests
class FakeUser extends Model
{
    use Auditable;

    protected $table = 'fake_users';
    protected $guarded = [];
    public $timestamps = true;
}

class AuditableTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [ModelAuditorServiceProvider::class];
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpDatabase();
    }

    private function setUpDatabase(): void
    {
        $this->app['db']->connection()->getSchemaBuilder()->create('audits', function ($table) {
            $table->id();
            $table->nullableMorphs('user');
            $table->morphs('auditable');
            $table->string('event');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->text('reason')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        $this->app['db']->connection()->getSchemaBuilder()->create('fake_users', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->timestamps();
        });
    }

    /** @test */
    public function it_records_a_created_audit(): void
    {
        $user = FakeUser::create(['name' => 'Alice', 'email' => 'alice@example.com']);

        $this->assertDatabaseHas('audits', [
            'auditable_type' => FakeUser::class,
            'auditable_id'   => $user->id,
            'event'          => 'created',
        ]);
    }

    /** @test */
    public function it_records_an_updated_audit_with_old_and_new_values(): void
    {
        $user = FakeUser::create(['name' => 'Alice', 'email' => 'alice@example.com']);
        $user->update(['name' => 'Alice Updated']);

        $audit = Audit::where('event', 'updated')->first();

        $this->assertEquals('Alice', $audit->old_values['name']);
        $this->assertEquals('Alice Updated', $audit->new_values['name']);
    }

    /** @test */
    public function it_records_a_reason_when_provided(): void
    {
        $user = FakeUser::create(['name' => 'Bob', 'email' => 'bob@example.com']);

        Auditor::withReason('Admin correction');
        $user->update(['name' => 'Robert']);

        $audit = Audit::where('event', 'updated')->first();
        $this->assertEquals('Admin correction', $audit->reason);
    }

    /** @test */
    public function it_skips_auditing_when_disabled(): void
    {
        Auditor::withoutAuditing(function () {
            FakeUser::create(['name' => 'Silent', 'email' => 'silent@example.com']);
        });

        $this->assertDatabaseMissing('audits', ['event' => 'created']);
    }

    /** @test */
    public function it_can_filter_audits_by_field(): void
    {
        $user = FakeUser::create(['name' => 'Charlie', 'email' => 'charlie@example.com']);
        $user->update(['name' => 'Charles']);
        $user->update(['email' => 'charles@example.com']);

        $nameAudits = $user->audits()->field('name')->get();

        $this->assertCount(1, $nameAudits);
    }
}
