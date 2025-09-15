<?php
include '../config/database.php';
include '../includes/header.php';

// Fetch books from database
$query = "SELECT b.BookID, b.Title, b.Author, b.Price, b.Stock, 
                 c.Name as Category, p.Name as Publisher, s.Name as Supplier
          FROM Books b
          JOIN Category c ON b.CategoryID = c.CategoryID
          JOIN Publisher p ON b.PublisherID = p.PublisherID
          JOIN Supplier s ON b.SupplierID = s.SupplierID";
$stid = oci_parse($conn, $query);
oci_execute($stid);
?>

<div class="module-header">
    <h2>Book Management</h2>
    <button class="btn-add" onclick="openModal('addBookModal')">Add New Book</button>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Category</th>
            <th>Publisher</th>
            <th>Supplier</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = oci_fetch_assoc($stid)): ?>
        <tr>
            <td><?php echo $row['BOOKID']; ?></td>
            <td><?php echo $row['TITLE']; ?></td>
            <td><?php echo $row['AUTHOR']; ?></td>
            <td><?php echo $row['PRICE']; ?></td>
            <td><?php echo $row['STOCK']; ?></td>
            <td><?php echo $row['CATEGORY']; ?></td>
            <td><?php echo $row['PUBLISHER']; ?></td>
            <td><?php echo $row['SUPPLIER']; ?></td>
            <td>
                <button class="btn-edit" onclick="editBook(<?php echo $row['BOOKID']; ?>)">Edit</button>
                <button class="btn-delete" onclick="deleteBook(<?php echo $row['BOOKID']; ?>)">Delete</button>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<!-- Add Book Modal -->
<div id="addBookModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addBookModal')">&times;</span>
        <h2>Add New Book</h2>
        <form action="process_book.php" method="POST">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" required>
            </div>
            
            <div class="form-group">
                <label for="author">Author:</label>
                <input type="text" id="author" name="author" required>
            </div>
            
            <div class="form-group">
                <label for="price">Price:</label>
                <input type="number" id="price" name="price" step="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="stock">Stock:</label>
                <input type="number" id="stock" name="stock" required>
            </div>
            
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required>
                    <?php
                    $cat_query = "SELECT CategoryID, Name FROM Category";
                    $cat_stid = oci_parse($conn, $cat_query);
                    oci_execute($cat_stid);
                    while ($cat = oci_fetch_assoc($cat_stid)) {
                        echo "<option value='" . $cat['CATEGORYID'] . "'>" . $cat['NAME'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="publisher">Publisher:</label>
                <select id="publisher" name="publisher" required>
                    <?php
                    $pub_query = "SELECT PublisherID, Name FROM Publisher";
                    $pub_stid = oci_parse($conn, $pub_query);
                    oci_execute($pub_stid);
                    while ($pub = oci_fetch_assoc($pub_stid)) {
                        echo "<option value='" . $pub['PUBLISHERID'] . "'>" . $pub['NAME'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="supplier">Supplier:</label>
                <select id="supplier" name="supplier" required>
                    <?php
                    $sup_query = "SELECT SupplierID, Name FROM Supplier";
                    $sup_stid = oci_parse($conn, $sup_query);
                    oci_execute($sup_stid);
                    while ($sup = oci_fetch_assoc($sup_stid)) {
                        echo "<option value='" . $sup['SUPPLIERID'] . "'>" . $sup['NAME'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit">Add Book</button>
                <button type="button" onclick="closeModal('addBookModal')">Cancel</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>