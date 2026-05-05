<?php

return [
    'language_changed' => 'Language has been updated.',
    'success' => 'Operation completed successfully.',
    'error' => 'An error occurred. Please try again.',
    'warning' => 'Please review the highlighted information.',
    'info' => 'Please note the following information.',

    'notifications' => [
        'marked_read' => 'Notification marked as read.',
        'all_marked_read' => 'All notifications marked as read.',
    ],

    'attendance' => [
        'already_checked_in' => 'This member is already checked in today and has not checked out yet.',
        'no_active_subscription' => 'Cannot check in. This member does not have an active subscription.',
        'check_in_success' => 'Check-in recorded successfully.',
        'already_checked_out' => 'This record is already checked out.',
        'check_out_success' => 'Check-out recorded successfully.',
        'updated_success' => 'Attendance updated successfully.',
    ],

    'users' => [
        'created' => 'User created successfully.',
        'updated' => 'User updated successfully.',
        'deleted' => 'User deleted successfully.',
        'status_updated' => 'User status updated successfully.',
    ],

    'employees' => [
        'created' => 'Employee added successfully.',
        'updated' => 'Employee data updated successfully.',
        'status_updated' => 'Employee status updated successfully.',
        'deleted' => 'Employee and related data deleted successfully.',
        'temporary_password_notice' => 'The temporary password for this account is shown below. This is the only time it will be displayed — please save it now.',
    ],

    'coaches' => [
        'created' => 'Coach added successfully.',
        'updated' => 'Coach data updated successfully.',
        'status_updated' => 'Coach status updated successfully.',
        'deleted' => 'Coach deleted successfully.',
        'temporary_password_notice' => 'The temporary password for this account is shown below. This is the only time it will be displayed — please save it now.',
    ],

    'members' => [
        'created' => 'Member added successfully.',
        'updated' => 'Member data updated successfully.',
        'status_updated' => 'Member status updated successfully.',
        'deleted' => 'Member and related data deleted successfully.',
        'profile_missing' => 'No member profile is linked to your account.',
        'temporary_password_notice' => 'The temporary password for this account is shown below. This is the only time it will be displayed — please save it now.',
    ],

    'subscriptions' => [
        'active_exists_create' => 'This member already has an active subscription. You cannot create another active subscription before the current one expires or is cancelled.',
        'active_exists_activate' => 'This member already has an active subscription. You cannot activate another subscription before the current one expires or is cancelled.',
        'created' => 'Subscription created successfully.',
        'updated' => 'Subscription updated successfully.',
        'deleted' => 'Subscription deleted successfully.',
    ],

    'payments' => [
        'cancelled_subscription' => 'Cannot record a payment for a cancelled subscription.',
        'amount_exceeds_remaining' => 'Payment amount exceeds the remaining subscription amount (:remaining).',
        'created' => 'Payment recorded successfully.',
        'updated' => 'Payment updated successfully.',
    ],

    'subscription_types' => [
        'created' => 'Subscription type added successfully.',
        'updated' => 'Subscription type updated successfully.',
        'deleted' => 'Subscription type deleted successfully.',
        'status_updated' => 'Subscription type status updated successfully.',
    ],

    'training_programs' => [
        'members_exceed_capacity' => 'Selected members exceed the program maximum capacity.',
        'created' => 'Training program created successfully.',
        'updated' => 'Training program updated successfully.',
        'deleted' => 'Training program deleted successfully.',
    ],

    'training_sessions' => [
        'date_out_of_range' => 'Session date must be within the training program period (:start to :end).',
        'updated' => 'Training session updated successfully.',
        'deleted' => 'Training session deleted successfully.',
        'status_updated' => 'Session status updated successfully.',
    ],

    'coupons' => [
        'created' => 'Discount coupon created successfully.',
        'updated' => 'Discount coupon updated successfully.',
        'used_cannot_delete' => 'Cannot delete a coupon that has been used. You can deactivate it instead.',
        'deleted' => 'Discount coupon deleted successfully.',
    ],

    'refunds' => [
        'amount_exceeds_available' => 'Refund amount exceeds available payment amount.',
        'created' => 'Refund request created successfully.',
        'cannot_approve' => 'This request cannot be approved.',
        'approved' => 'Refund approved successfully.',
        'cannot_reject' => 'This request cannot be rejected.',
        'rejected' => 'Refund request rejected.',
    ],

    'documents' => [
        'uploaded' => 'Document uploaded successfully.',
        'deleted' => 'Document deleted.',
    ],

    'medical_consent' => [
        'saved' => 'Medical consent saved successfully.',
    ],

    'goals' => [
        'created' => 'Training goal added successfully.',
        'updated' => 'Training goal updated successfully.',
    ],

    'measurements' => [
        'saved' => 'Measurements recorded successfully.',
    ],

    'notes' => [
        'created' => 'Training note added successfully.',
    ],

    'settings' => [
        'updated' => 'Settings updated successfully.',
    ],
];
