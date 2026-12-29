<?php
function csrf_field(): string
{
    $_SESSION["csrf"] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION["csrf"] . '">';
}

/**
 * Store an uploaded picture in ADMIN/uploads. The type comes from the file's content,
 * never from its name. Returns the file name, or null if it is not an allowed image.
 */
function save_image(?array $file): ?string
{
    if (!$file || $file["error"] !== UPLOAD_ERR_OK || $file["size"] > 5 * 1024 * 1024) {
        return null;
    }
    $types = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_GIF => "gif"];
    $type = @getimagesize($file["tmp_name"])[2] ?? null;
    if (!isset($types[$type])) {
        return null;
    }
    $dir = __DIR__ . "/../ADMIN/uploads";
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $name = bin2hex(random_bytes(12)) . "." . $types[$type];
    return move_uploaded_file($file["tmp_name"], "$dir/$name") ? $name : null;
}

// Every POST request must carry the token of the visitor's own session.
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && !(isset($_SESSION["csrf"], $_POST["csrf"]) && is_string($_POST["csrf"]) && hash_equals($_SESSION["csrf"], $_POST["csrf"]))) {
    http_response_code(403);
    exit("Невалидна или изтекла форма. Върнете се назад и опитайте отново.");
}
