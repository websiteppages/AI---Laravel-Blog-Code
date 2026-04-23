{{--

    # Notifications queue-ல் process ஆக
    ------------------------------------
        php artisan queue:work

    # Background-ல் run செய்ய (Linux)
    -------------------------------------
        php artisan queue:work --daemon &

    # Sync driver (Development-ல் — queue இல்லாமல் directly)
    -----------------------------------------------------------
        # .env-ல்:
        -----------
            QUEUE_CONNECTION=sync

--}}
