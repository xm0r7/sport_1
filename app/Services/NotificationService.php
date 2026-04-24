<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Subscription;
use App\Models\TrainingSession;
use App\Models\User;
use Carbon\Carbon;

class NotificationService
{
    /**
     * Generate subscription-based notifications for all relevant users.
     * Call this from dashboards or via a scheduled command.
     */
    public static function generateSubscriptionAlerts(): void
    {
        $today = Carbon::today();

        // Expired subscriptions (status still active but end_date passed)
        $expired = Subscription::where('status', 'active')
            ->where('end_date', '<', $today)
            ->with('member')
            ->get();

        foreach ($expired as $sub) {
            $memberName = $sub->member ? $sub->member->first_name . ' ' . $sub->member->last_name : 'عضو';

            // Notify the member
            if ($sub->member?->user_id) {
                self::createIfNotExists(
                    $sub->member->user_id,
                    'اشتراك منتهي',
                    "اشتراكك انتهى بتاريخ {$sub->end_date->format('Y-m-d')}. يرجى التجديد.",
                    'danger',
                    "subscription_expired_{$sub->id}"
                );
            }

            // Notify admins and employees
            self::notifyAdminsAndEmployees(
                'اشتراك منتهي',
                "اشتراك العضو {$memberName} انتهى بتاريخ {$sub->end_date->format('Y-m-d')}.",
                'danger',
                "admin_subscription_expired_{$sub->id}"
            );
        }

        // Expiring soon (within 7 days)
        $expiringSoon = Subscription::where('status', 'active')
            ->whereBetween('end_date', [$today, $today->copy()->addDays(7)])
            ->with('member')
            ->get();

        foreach ($expiringSoon as $sub) {
            $memberName = $sub->member ? $sub->member->first_name . ' ' . $sub->member->last_name : 'عضو';
            $daysLeft = $today->diffInDays($sub->end_date);

            // Notify the member
            if ($sub->member?->user_id) {
                self::createIfNotExists(
                    $sub->member->user_id,
                    'اشتراك قارب على الانتهاء',
                    "اشتراكك سينتهي خلال {$daysLeft} يوم ({$sub->end_date->format('Y-m-d')}).",
                    'warning',
                    "subscription_expiring_{$sub->id}_{$today->format('Y-m-d')}"
                );
            }

            // Notify admins and employees
            self::notifyAdminsAndEmployees(
                'اشتراك قارب على الانتهاء',
                "اشتراك العضو {$memberName} سينتهي خلال {$daysLeft} يوم.",
                'warning',
                "admin_subscription_expiring_{$sub->id}_{$today->format('Y-m-d')}"
            );
        }
    }

    /**
     * Generate upcoming session notifications for coaches and members.
     */
    public static function generateSessionAlerts(): void
    {
        $today = Carbon::today();
        $upcoming = TrainingSession::where('date', '>=', $today)
            ->where('date', '<=', $today->copy()->addDays(3))
            ->where('status', '!=', 'cancelled')
            ->with(['coach', 'trainingProgram.members'])
            ->get();

        foreach ($upcoming as $session) {
            $sessionDate = $session->date->format('Y-m-d');
            $sessionTitle = $session->title ?? 'جلسة تدريبية';

            // Notify Coach
            if ($session->coach?->user_id) {
                self::createIfNotExists(
                    $session->coach->user_id,
                    'جلسة تدريبية قادمة',
                    "لديك جلسة \"{$sessionTitle}\" بتاريخ {$sessionDate}.",
                    'info',
                    "coach_session_{$session->id}_{$sessionDate}"
                );
            }

            // Notify admins
            self::notifyAdminsAndEmployees(
                'جلسة تدريبية قادمة',
                "جلسة \"{$sessionTitle}\" بتاريخ {$sessionDate}.",
                'info',
                "admin_session_{$session->id}_{$sessionDate}"
            );

            // Notify members enrolled in the program
            if ($session->trainingProgram) {
                foreach ($session->trainingProgram->members as $member) {
                    if ($member->user_id) {
                        self::createIfNotExists(
                            $member->user_id,
                            'جلسة تدريبية قادمة',
                            "لديك جلسة \"{$sessionTitle}\" بتاريخ {$sessionDate}.",
                            'info',
                            "member_session_{$session->id}_{$sessionDate}"
                        );
                    }
                }
            }
        }
    }

    /**
     * Create a notification only if one with the same unique key doesn't exist today.
     */
    private static function createIfNotExists(int $userId, string $title, string $message, string $type, string $uniqueKey): void
    {
        $exists = Notification::where('user_id', $userId)
            ->where('title', $title)
            ->where('message', $message)
            ->whereDate('created_at', Carbon::today())
            ->exists();

        if (!$exists) {
            Notification::create([
                'user_id' => $userId,
                'title'   => $title,
                'message' => $message,
                'type'    => $type,
            ]);
        }
    }

    /**
     * Send notification to all admin and employee users.
     */
    private static function notifyAdminsAndEmployees(string $title, string $message, string $type, string $uniqueKey): void
    {
        $users = User::role(['admin', 'employee'])->get();

        foreach ($users as $user) {
            self::createIfNotExists($user->id, $title, $message, $type, $uniqueKey);
        }
    }
}
