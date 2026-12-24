
<?php
/*
 * Full Name: HAREESHINY A/P S RAJANDRAN
 * Student Reg. Number: 18DIT25F1174
 * Class: DIT4D
 * Track & Group: SW4_G2
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

class FeeCalculator
{
    public static function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {

        $courts = require __DIR__ . '/../../data/courts.php';

        if (!isset($courts[$courtId])) {
            throw new InvalidArgumentException("Invalid court ID.");
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException(
                "Booking duration must be between 1 and 4 hours."
            );
        }

        $start = DateTime::createFromFormat('H:i', $startTime);

        if (!$start || $start->format('H:i') !== $startTime) {
            throw new InvalidArgumentException("Invalid start time.");
        }

        $startHour = (int) $start->format('H');

        if ($startHour < 8 || ($startHour + $hours) > 22) {
            throw new InvalidArgumentException(
                "Booking must be between 08:00 and 22:00."
            );
        }

        $court = $courts[$courtId];
        $total = 0.0;

        for ($i = 0; $i < $hours; $i++) {
            $currentHour = $startHour + $i;

            if ($currentHour >= 17 && $currentHour < 22) {
                $total += $court['peakRate'];
            } else {
                $total += $court['normalRate'];
            }
        }

        if ($hours >= 3) {
            $total *= 0.90;
        }

        return round($total, 2);
    }
}
