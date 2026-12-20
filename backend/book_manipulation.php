<?php
require_once __DIR__ . '/config.php';
header("Content-Type: application/json");

$action = $_POST['action'] ?? '';
$bookId = $_POST['book_id'] ?? 0;

// ✅ Add New Book (Fully Validated)
if ($action === "add") {
    $title     = trim($_POST['title'] ?? '');
    $genre     = trim($_POST['genre'] ?? '');
    $isbn      = trim($_POST['isbn'] ?? '');
    $author    = trim($_POST['author'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');

    // Ensure numeric values are properly validated
    $year  = isset($_POST['year'])  && is_numeric($_POST['year'])  ? (int)$_POST['year']  : -1;
    $stock = isset($_POST['stock']) && is_numeric($_POST['stock']) ? (int)$_POST['stock'] : -1;
    $price = isset($_POST['price']) && is_numeric($_POST['price']) ? (float)$_POST['price'] : -1;

    // ✅ Error Handling for Missing or Invalid Fields
    if (
        empty($title) || empty($isbn) || empty($author) || empty($publisher) ||
        $year < 1000 || $year > 9999 || $stock < 0 || $price < 0
    ) {
        echo json_encode(["success" => false, "error" => "Missing or invalid fields"]);
        exit;
    }

    // ✅ Prepare and insert book
    $stmt = $conn->prepare(
        "INSERT INTO Books (Title, Genre, ISBN, Author, Stock, YearPublished, PublicationCompany, Price)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssisis", $title, $genre, $isbn, $author, $stock, $year, $publisher, $price);

    echo json_encode(["success" => $stmt->execute()]);
    $stmt->close();
    $conn->close();
    exit;
}

// ✅ Increase / Decrease Stock
if ($action === "update_stock") {
    $direction = $_POST['direction'] ?? '';
    $change = ($direction === "increase") ? 1 : -1;

    $stmt = $conn->prepare("UPDATE Books SET Stock = Stock + ? WHERE Book_ID = ?");
    $stmt->bind_param("ii", $change, $bookId);

    if ($stmt->execute()) {
        $result = $conn->query("SELECT Stock FROM Books WHERE Book_ID = $bookId");
        $newStock = $result->fetch_assoc()['Stock'];
        echo json_encode(["success" => true, "new_stock" => $newStock]);
    } else {
        echo json_encode(["success" => false, "error" => "Stock update failed"]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

// ✅ Delete Book
if ($action === "delete") {
    $stmt = $conn->prepare("DELETE FROM Books WHERE Book_ID = ?");
    $stmt->bind_param("i", $bookId);

    echo json_encode(["success" => $stmt->execute()]);
    $stmt->close();
    $conn->close();
    exit;
}

// ✅ Handle Unknown Actions
$conn->close();
echo json_encode(["success" => false, "error" => "Unknown action"]);
exit;