<?php
namespace local_th_bundleassign_api\service;

defined('MOODLE_INTERNAL') || die();

/**
 * Calculates study expiry for combo assignments.
 */
class study_time_calculator {
    /** Supported persisted unit values. */
    public const UNIT_DAY = 'day';
    public const UNIT_WEEK = 'week';
    public const UNIT_MONTH = 'month';
    public const UNIT_YEAR = 'year';

    /**
     * Normalise a configured/persisted unit.
     *
     * Legacy or invalid values deliberately fall back to month because
     * study_time historically used months.
     */
    public static function normalise_unit(?string $unit): string {
        $unit = strtolower(trim((string)$unit));

        if (in_array($unit, [
            self::UNIT_DAY,
            self::UNIT_WEEK,
            self::UNIT_MONTH,
            self::UNIT_YEAR,
        ], true)) {
            return $unit;
        }

        return self::UNIT_MONTH;
    }

    /**
     * Return the default unit for newly-created combo assignments.
     */
    public static function get_default_unit(): string {
        $configured = get_config('local_th_bundleassign_api', 'study_time_unit');

        // Backward compatibility with the previous UAT setting name.
        if ($configured === false || $configured === '') {
            $configured = get_config('local_th_bundleassign_api', 'service_study_time_unit');
        }

        return self::normalise_unit(
            $configured === false ? self::UNIT_MONTH : (string)$configured
        );
    }

    /**
     * Backward-compatible alias retained for older callers.
     */
    public static function get_default_service_unit(): string {
        return self::get_default_unit();
    }

    /**
     * Calculate expiry from assignment date + study duration.
     *
     * @param int $dateassign Unix timestamp used as the assignment start.
     * @param int $studytime Study duration value.
     * @param string $unit day, week, month or year.
     * @param int $extramonths Additional months appended after study duration.
     * @return int Unix timestamp, or 0 when there is no duration.
     */
    public static function calculate_timeend(
        int $dateassign,
        int $studytime,
        string $unit,
        int $extramonths = 0
    ): int {
        if ($dateassign <= 0) {
            return 0;
        }

        $studytime = max(0, $studytime);
        $extramonths = max(0, $extramonths);
        $unit = self::normalise_unit($unit);

        if ($studytime <= 0 && $extramonths <= 0) {
            return 0;
        }

        $datetime = \DateTimeImmutable::createFromFormat(
            'U',
            (string)$dateassign,
            new \DateTimeZone('UTC')
        );

        if (!$datetime) {
            throw new \moodle_exception('Invalid assignment date: ' . $dateassign);
        }

        if ($studytime > 0) {
            $unitword = $unit;
            if ($studytime !== 1) {
                $unitword .= 's';
            }
            $datetime = $datetime->modify('+' . $studytime . ' ' . $unitword);
        }

        if ($extramonths > 0) {
            $suffix = $extramonths === 1 ? '' : 's';
            $datetime = $datetime->modify('+' . $extramonths . ' month' . $suffix);
        }

        return $datetime->getTimestamp();
    }

    /**
     * Calculate service expiry from assignment date + study duration + review months.
     */
    public static function calculate_service_timeend(int $dateassign, int $studytime, string $unit): int {
        $reviewmonths = get_config('local_th_bundleassign_api', 'service_review_months');
        $reviewmonths = $reviewmonths === false || $reviewmonths === ''
            ? 6
            : max(0, (int)$reviewmonths);

        return self::calculate_timeend($dateassign, $studytime, $unit, $reviewmonths);
    }
}
