<?php

use Okanelife\Domain\IncomeRepository;
use Okanelife\Domain\StatsService;

return [
    '"This month" and "this year" follow the Japanese calendar, not UTC' => function () {
        $userId = (int) test_create_user()['id'];
        (new IncomeRepository())->create($userId, [
            'amount' => 3000, 'amount_precision' => 'exact',
            'income_date' => '2027-01-01', 'date_precision' => 'day',
            'source_id' => null, 'company_id' => null, 'memo' => null,
        ]);

        // 05:00 on New Year's Day in Japan is still 2026-12-31 in UTC.
        $summary = (new StatsService())->summary($userId, new \DateTimeImmutable('2026-12-31 20:00:00 UTC'));

        assert_equal(3000, $summary['this_month_total']);
        assert_equal(3000, $summary['this_year_total']);
    },
];
