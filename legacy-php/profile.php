<?php
require_once __DIR__ . '/includes/auth_guard.php';

// Ensure user info exists
$username = $_SESSION['user_uname'] ?? '';
$level = $_SESSION['user_level'] ?? '';

function render_profile(): void {
    global $username, $level;

    echo "<!doctype html>\n";
    echo "<html lang=\"en\">\n";
    echo "<head>\n";
    echo "  <meta charset=\"utf-8\">\n";
    echo "  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1, shrink-to-fit=no\">\n";
    echo "  <link rel=\"stylesheet\" href=\"bootstrap-4.3.1-dist\\css\\bootstrap.min.css\">\n";
    echo "  <title>Profile</title>\n";
    echo "</head>\n";
    echo "<body class=\"bg-light\">\n";

    echo "<div class=\"container mt-5\">\n";
    echo "  <div class=\"card\">\n";
    echo "    <div class=\"card-header bg-primary text-white\">\n";
    echo "      Your Profile\n";
    echo "    </div>\n";
    echo "    <div class=\"card-body\">\n";

    echo "      <div class=\"row\">\n";
    echo "        <div class=\"col-md-6 mb-3\">\n";
    echo "          <strong>Username:</strong>\n";
    echo "          <div class=\"text-muted\">" . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') . "</div>\n";
    echo "        </div>\n";
    echo "        <div class=\"col-md-6 mb-3\">\n";
    echo "          <strong>User Level:</strong>\n";
    echo "          <div class=\"text-muted\">" . htmlspecialchars((string)$level, ENT_QUOTES, 'UTF-8') . "</div>\n";
    echo "        </div>\n";
    echo "      </div>\n";

    echo "      <a href=\"Home.php\" class=\"btn btn-outline-primary\">Back to Home</a>\n";
    echo "      <a href=\"logout.php\" class=\"btn btn-danger ml-2\">Logout</a>\n";

    echo "    </div>\n";
    echo "  </div>\n";
    echo "</div>\n";

    echo "</body>\n";
    echo "</html>\n";
}

render_profile();

