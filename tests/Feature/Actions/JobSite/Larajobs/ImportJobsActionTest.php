<?php

use App\Actions\JobSite\Larajobs\Feed\GetJobsAction;
use App\Actions\JobSite\Larajobs\ImportJobsAction;
use App\Enums\UserEnum;
use App\Models\Job;
use App\Models\User;
use Mockery\MockInterface;
use SimplePie\Item;

describe('Larajobs - ImportJobsAction tests', function () {
    it('imports jobs from Larajobs API', function () {
        // Arrange
        Http::fake();

        $user = User::find(UserEnum::MAIN->value);
        $jobs = fixtureAsJson('larajobs/feed');
        $list = [];

        foreach ($jobs as $job) {
            // The feed parser nests every value as [0]['data']
            $fields = collect($job['data']['child']['https://larajobs.com'])
                ->map(fn (array $field) => [$field])
                ->all();

            $item = Mockery::mock(Item::class);
            $item->data = ['child' => ['https://larajobs.com' => $fields]];
            $item->shouldReceive('get_id')->andReturn($job['get_id']);
            $item->shouldReceive('get_title')->andReturn($job['get_title']);
            $item->shouldReceive('get_date')->andReturn($job['get_date']);
            $item->shouldReceive('get_link')->andReturn($job['get_id']);

            $list[] = $item;
        }

        $getJobsMock = mock(GetJobsAction::class, function (MockInterface $mock) use ($list) {
            $mock->shouldReceive('execute')
                ->once()
                ->andReturn($list);
        });

        $this->app->bind(GetJobsAction::class, fn () => $getJobsMock);

        // Act
        $result = resolve(ImportJobsAction::class)->execute($user);

        // Assert
        expect($result)->toBe(2)
            ->and(Job::where('user_id', $user->id)->whereIn('job_id', ['12345', '67890'])->count())->toBe(2);
    });
});
