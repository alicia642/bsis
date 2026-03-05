<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$message='';$messageType='';
$uid=intval($_GET['id']??0);
if(!$uid) die('User ID missing');
$stmt=$conn->prepare("SELECT * FROM users WHERE user_id=?");
$stmt->bind_param("i",$uid);
$stmt->execute();
$user=$stmt->get_result()->fetch_assoc();
$stmt->close();
if(!$user) die('User not found');

if($_SERVER['REQUEST_METHOD']==='POST'){
    $full_name=sanitizeInput($_POST['full_name']??'');
    $email=sanitizeInput($_POST['email']??'');
    $username=sanitizeInput($_POST['username']??'');
    $role=sanitizeInput($_POST['role']??'user');
    $errors=[];
    if(empty($full_name)) $errors[]='Name required';
    if(empty($email) || !filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Valid email required';
    if(empty($username)) $errors[]='Username required';
    if(!in_array($role,['admin','librarian','staff','user'])) $role='user';
    if(empty($errors)){
        $stmt=$conn->prepare("UPDATE users SET full_name=?, email=?, username=?, role=? WHERE user_id=?");
        $stmt->bind_param("ssssi",$full_name,$email,$username,$role,$uid);
        if($stmt->execute()){
            $message='User updated';$messageType='success';
            $user['full_name']=$full_name;$user['email']=$email;$user['username']=$username;$user['role']=$role;
        } else { $message='Error: '.$stmt->error;$messageType='error'; }
        $stmt->close();
    } else { $message=implode("<br>",$errors);$messageType='error'; }
}
?>
<div class="form-container">
    <h2>Edit User</h2>
    <?php if($message): ?><div class="message <?php echo $messageType;?>"><?php echo $message;?></div><?php endif; ?>
    <form method="POST" action="">
        <div class="form-group"><label for="full_name">Full Name *</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']);?>" required></div>
        <div class="form-group"><label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']);?>" required></div>
        <div class="form-group"><label for="username">Username *</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']);?>" required></div>
        <div class="form-group"><label for="role">Role *</label>
            <select id="role" name="role">
                <option value="user" <?php if($user['role']=='user') echo 'selected';?>>User Account</option>
                <option value="staff" <?php if($user['role']=='staff') echo 'selected';?>>Staff Account</option>
                <option value="librarian" <?php if($user['role']=='librarian') echo 'selected';?>>Librarian Account</option>
                <option value="admin" <?php if($user['role']=='admin') echo 'selected';?>>Admin Account</option>
            </select></div>
        <button class="btn btn-block" type="submit">Save</button>
    </form>
</div>
<?php closeDBConnection($conn); include '../includes/footer.php';

