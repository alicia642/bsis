<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$message='';$messageType='';
$pid=intval($_GET['id']??0);
if(!$pid) die('Publisher ID missing');
$stmt=$conn->prepare("SELECT * FROM publishers WHERE publisher_id=?");
$stmt->bind_param("i",$pid);
$stmt->execute();
$pub=$stmt->get_result()->fetch_assoc();
$stmt->close();
if(!$pub) die('Publisher not found');

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=sanitizeInput($_POST['name']??'');
    $address=sanitizeInput($_POST['address']??'');
    $contact=sanitizeInput($_POST['contact_number']??'');
    $errors=[];
    if(empty($name)) $errors[]='Name required';
    if(empty($errors)){
        $stmt=$conn->prepare("UPDATE publishers SET name=?, address=?, contact_number=? WHERE publisher_id=?");
        $stmt->bind_param("sssi",$name,$address,$contact,$pid);
        if($stmt->execute()){
            $message='Publisher updated';$messageType='success';
            $pub['name']=$name; $pub['address']=$address; $pub['contact_number']=$contact;
        } else { $message='Error: '.$stmt->error; $messageType='error'; }
        $stmt->close();
    } else { $message=implode("<br>",$errors); $messageType='error'; }
}
?>
<div class="form-container">
    <h2>Edit Publisher</h2>
    <?php if($message): ?><div class="message <?php echo $messageType;?>"><?php echo $message;?></div><?php endif; ?>
    <form method="POST" action="">
        <div class="form-group"><label for="name">Name *</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($pub['name']);?>" required></div>
        <div class="form-group"><label for="address">Address</label>
            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($pub['address']);?>"></div>
        <div class="form-group"><label for="contact_number">Contact Number</label>
            <input type="text" id="contact_number" name="contact_number" value="<?php echo htmlspecialchars($pub['contact_number']);?>"></div>
        <button class="btn btn-block" type="submit">Save</button>
    </form>
</div>
<?php closeDBConnection($conn); include '../includes/footer.php';

