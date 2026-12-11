<?php

return [
    /*
    | Copy that needs Adam Shapiro's written sign-off before it goes live
    | (marked [Adam approves] in the Batch 1 page edits). Keep OFF until he approves.
    */
    'adam_approved' => (bool) env('SITE_ADAM_APPROVED', false),

    /*
    | Celebrating Justice (Trial Lawyers Journal) episode page. Not in the repo or the
    | spec; the podcast link renders only once this is set.
    */
    'podcast_episode_url' => env('SITE_PODCAST_URL'),
];
