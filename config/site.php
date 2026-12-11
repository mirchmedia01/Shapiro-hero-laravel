<?php

return [
    /*
    | Copy that needs Adam Shapiro's written sign-off before it goes live
    | (marked [Adam approves] in the Batch 1 page edits). Keep OFF until he approves.
    */
    'adam_approved' => (bool) env('SITE_ADAM_APPROVED', false),
];
