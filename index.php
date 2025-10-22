<?php
$library = [
    "Fiction" => [
        "Fantasy" => ["Harry Potter", "The Hobbit"],
        "Mystery" => ["Sherlock Holmes", "Gone Girl"]
    ],
    "Non-Fiction" => [
        "Science" => ["A Brief History of Time", "The Selfish Gene"],
        "Biography" => ["Steve Jobs", "Becoming"]
    ]
];
$bookInfo = [
    "Harry Potter" => ["author" => "J.K. Rowling", "year" => 1997, "genre" => "Fantasy"],
    "The Hobbit" => ["author" => "J.R.R. Tolkien", "year" => 1937, "genre" => "Fantasy"],
    "Sherlock Holmes" => ["author" => "Arthur Conan Doyle", "year" => 1887, "genre" => "Mystery"],
    "Gone Girl" => ["author" => "Gillian Flynn", "year" => 2012, "genre" => "Mystery"],
    "A Brief History of Time" => ["author" => "Stephen Hawking", "year" => 1988, "genre" => "Science"],
    "Becoming" => ["author" => "Michelle Obama", "year" => 2018, "genre" => "Biography"]
];
function displayLibrary($library)
{
    echo '<ul class="list-group list-group-flush">';
    foreach ($library as $category => $subcategories) {
        echo '<li class="list-group-item">';
        echo "<strong>$category</strong>";
        if (is_array($subcategories)) {
            displayLibrary($subcategories);
        } else {
            echo " - $subcategories";
        }
        echo '</li>';
    }
    echo '</ul>';
}
function getBookInfo($title, $bookInfo)
{
    if (isset($bookInfo[$title])) {
        $info = $bookInfo[$title];
        return "
        <div class='card shadow-sm mt-3'>
            <div class='card-body'>
                <h5 class='card-title'>$title</h5>
                <p><strong>Author:</strong> {$info['author']}</p>
                <p><strong>Year:</strong> {$info['year']}</p>
                <p><strong>Genre:</strong> {$info['genre']}</p>
            </div>
        </div>";
    } else {
        return "<div class='alert alert-danger mt-3'>Book not found.</div>";
    }
}
class Node {
    public $data;
    public $left;
    public $right;
    public function __construct($data) {
        $this->data = $data;
        $this->left = $this->right = null;
    }
}
class BinarySearchTree {
    public $root = null;
    public function insert($data) {
        $this->root = $this->insertNode($this->root, $data);
    }
    private function insertNode($node, $data) {
        if ($node === null) return new Node($data);
        if ($data < $node->data)
            $node->left = $this->insertNode($node->left, $data);
        else
            $node->right = $this->insertNode($node->right, $data);
        return $node;
    }
    public function search($data) {
        return $this->searchNode($this->root, $data);
    }
    private function searchNode($node, $data) {
        if ($node === null) return false;
        if ($node->data === $data) return true;
        if ($data < $node->data)
            return $this->searchNode($node->left, $data);
        else
            return $this->searchNode($node->right, $data);
    }
    public function inorderTraversal($node, &$result = []) {
        if ($node !== null) {
            $this->inorderTraversal($node->left, $result);
            $result[] = $node->data;
            $this->inorderTraversal($node->right, $result);
        }
        return $result;
    }
}
$output = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    if ($action === "viewLibrary") {
        ob_start();
        displayLibrary($library);
        $output = ob_get_clean();
    } elseif ($action === "viewBookDetails" && !empty($_POST["title"])) {
        $title = trim($_POST["title"]);
        $output = getBookInfo($title, $bookInfo);
    } elseif ($action === "searchBooks") {
        $bst = new BinarySearchTree();
        foreach (array_keys($bookInfo) as $book) {
            $bst->insert($book);
        }
        $titles = $bst->inorderTraversal($bst->root);
        $output = "<h5>Books (Alphabetical Order):</h5><ul class='list-group'>";
        foreach ($titles as $t) {
            $output .= "<li class='list-group-item'>$t</li>";
        }
        $output .= "</ul>";
        if (!empty($_POST["searchTitle"])) {
            $searchTitle = trim($_POST["searchTitle"]);
            $found = $bst->search($searchTitle);
            $output .= $found
                ? "<div class='alert alert-success mt-3'>Found: <strong>$searchTitle</strong></div>"
                : "<div class='alert alert-danger mt-3'>Not Found: <strong>$searchTitle</strong></div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library Organizer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-lg">
            <div class="card-body">
                <h1 class="text-center mb-4">📚 Digital Library Organizer</h1>
                <form method="POST" class="row g-3">
                    <div class="col-md-4">
                        <button type="submit" name="action" value="viewLibrary" class="btn btn-primary w-100">View Library</button>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="title" class="form-control" placeholder="Enter book title">
                        <button type="submit" name="action" value="viewBookDetails" class="btn btn-success w-100 mt-2">Get Book Details</button>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="searchTitle" class="form-control" placeholder="Search book title">
                        <button type="submit" name="action" value="searchBooks" class="btn btn-info w-100 mt-2 text-white">Search & Sort</button>
                    </div>
                </form>
                <hr class="my-4">
                <div id="output" class="mt-3">
                    <?= $output ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
