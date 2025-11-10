# Street Parsing Test

This application is a Laravel Command line app and uses Laravel Sail for ease of use.

You will need to clone the repo and cd into it.

The commands you will need to run is as follows:

`./vendor/bin/sail up -d`

If this error just double check you are not running anything on the default ports used by Sail in docker.

You will then need to connect to the container. The container name should be `sg-test-laravel.test-1`

`docker exec -it sg-test-laravel.test-1 bash`

Then run:

`php artisan street:parse-home-owner-data data.csv`

The `data.csv` is stored in the application storage path already.

This should output in json what is expected.

To run the tests (limited):

`php artisan test`