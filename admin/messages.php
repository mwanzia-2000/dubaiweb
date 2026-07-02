<?php include 'check.php'; ?>

<?php
// Retrieve all messages ordered by newest first
$messages = $query->select('messages', '*', null, null, 'created_at DESC');

// If a message is 'checked', update its status
if (isset($_POST['check_message_id'])) {
    $id = $_POST['check_message_id'];
    $query->eQuery("UPDATE messages SET status = 'checked' WHERE id = ?", [$id]);
    exit(json_encode(['status' => 'success']));
}

// If delete button is clicked
if (isset($_POST['delete_message_id'])) {
    $id = $_POST['delete_message_id'];
    $query->eQuery("DELETE FROM messages WHERE id = ?", [$id]);
    exit(json_encode(['status' => 'success']));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Messages Dashboard</title>
    <link href="../favicon.ico" rel="icon">
    <!-- css -->
    <?php include 'includes/css.php'; ?>
    <style>
        .no-message {
            text-align: center;
            color: #ff0000;
            font-size: 20px;
            font-weight: bold;
            background-color: #f8d7da;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border: 1px solid #f5c6cb;
        }
        .message-card {
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .unread-message {
            border-left: 4px solid #ffc107;
            background-color: #fffdf5;
        }
        .message-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .message-time {
            font-size: 0.85rem;
            color: #6c757d;
        }
        .message-subject {
            font-weight: 600;
            color: #343a40;
            margin: 10px 0;
        }
        .message-body {
            white-space: pre-wrap;
            line-height: 1.6;
        }
        .btn-action {
            margin-right: 5px;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php' ?>
        <div class="content-wrapper">

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Received Messages</h3>
                                </div>
                                
                                <div class="card-body">
                                    <?php if (count($messages) === 0): ?>
                                        <p class="no-message">No messages available.</p>
                                    <?php else: ?>
                                        <div class="messages-list">
                                            <?php foreach ($messages as $message): ?>
                                                <div class="card message-card <?php echo ($message['status'] == 'no_checked') ? 'unread-message' : ''; ?>">
                                                    <div class="card-body">
                                                        <div class="message-header d-flex justify-content-between">
                                                            <div>
                                                                <h5 class="mb-1"><?php echo htmlspecialchars($message['name']); ?></h5>
                                                                <small class="text-muted"><?php echo htmlspecialchars($message['email']); ?></small>
                                                            </div>
                                                            <div class="message-time">
                                                                <?php echo date('M j, Y g:i a', strtotime($message['created_at'])); ?>
                                                            </div>
                                                        </div>
                                                        
                                                        <h6 class="message-subject"><?php echo htmlspecialchars($message['subject']); ?></h6>
                                                        
                                                        <div class="message-body">
                                                            <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                                                        </div>
                                                        
                                                        <div class="mt-3">
                                                            <?php if ($message['status'] == 'no_checked'): ?>
                                                                <button class="btn btn-success btn-sm btn-action check-message" data-id="<?php echo $message['id']; ?>">
                                                                    <i class="fas fa-check"></i> Mark as Read
                                                                </button>
                                                            <?php endif; ?>
                                                            <button class="btn btn-danger btn-sm delete-message" data-id="<?php echo $message['id']; ?>">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Main Footer -->
        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- SCRIPTS -->
    <?php include 'includes/js.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Button to mark message as 'Checked'
            $('.check-message').on('click', function() {
                var messageId = $(this).data('id');
                $.post('', {
                    check_message_id: messageId
                }, function(response) {
                    location.reload();
                });
            });

            // Delete message
            $('.delete-message').on('click', function() {
                if(confirm('Are you sure you want to delete this message?')) {
                    var messageId = $(this).data('id');
                    $.post('', {
                        delete_message_id: messageId
                    }, function(response) {
                        location.reload();
                    });
                }
            });
        });
    </script>
</body>
</html>