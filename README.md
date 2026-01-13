# Social Application

Welcome to the Social Application, a full-featured social platform built with Laravel 12. This project includes both an API developed in Postman and a frontend built with Blade.

## Features

-   Full Authentication with OTP Email Verification
-   Posts CRUD with images
-   Comments
-   Likes (toggle)
-   Saved posts (toggle)
-   Followers/Followings
-   Search posts by body or user name
-   Blade frontend integrated with API
-   API secured with Sanctum
-   Pagination, eager loading, validation, image handling
-   Notifications when a user is liked or commented on a post

## Installation

1. Clone the repository: `git clone https://github.com/your-username/social-app.git`
2. Install dependencies: `composer install`
3. Generate an application key: `php artisan key:generate`
4. Run migrations: `php artisan migrate`

## API Development

The API for this social application was developed using Postman. The following endpoints are available:

-   Authentication:

    -   POST /api/login: Log in with email and password.
    -   POST /api/register: Register a new user.
    -   POST /api/logout: Log out the current user.
    -   POST /api/verify: Verify the user's email with OTP.
    -   POST /api/forget-password: Send OTP to reset password.
    -   POST /api/reset-password: Reset password.
        -POST /api/change-password: Change password.

-   Posts:
    -   GET /api/posts: Retrieve a list of posts.
    -   POST /api/posts: Create a new post.
    -   PUT /api/posts/{id}: Update an existing post.
    -   DELETE /api/posts/{id}: Delete a post.
-   Comments:
    -   POST /api/comments: Create a new comment.
    -   DELETE /api/comments/{id}: Delete a comment.
-   Likes:
    -   POST /api/likes: Like a post.
    -   DELETE /api/likes/{id}: Unlike a post.
-   Saved Posts:
    -   POST /api/saved-posts: Save a post.
    -   DELETE /api/saved-posts/{id}: Unsave a post.
-   Followers/Followings:
    -   POST /api/followers: Follow a user.
    -   DELETE /api/followers/{id}: Unfollow a user.

## Frontend Development

The frontend of this social application was built using Blade, Laravel's templating engine. The frontend is integrated with the API endpoints mentioned above.

## Usage

1. Run the application: `php artisan serve`
2. Access the application in your browser at `http://localhost:8000`

## Contributing

Contributions are welcome! If you find any issues or have suggestions for improvements, please open an issue or submit a pull request.

## License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for more information.
