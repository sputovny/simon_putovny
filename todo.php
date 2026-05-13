<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moje To-Do List</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; }
        h1 { text-align: center; }
        form { display: flex; gap: 10px; margin-bottom: 20px; }
        input[type="text"] { flex: 1; padding: 10px; font-size: 16px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        
        ul { list-style: none; padding: 0; }
        li { 
            padding: 12px; 
            background: #f8f9fa; 
            margin-bottom: 8px; 
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .done { text-decoration: line-through; color: #6c757d; }
        .delete { color: red; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <h1>📝 To-Do List</h1>

    <!-- Pridanie úlohy -->
    <form method="POST">
        <input type="text" name="task" placeholder="Nová úloha..." required>
        <button type="submit" name="add">Pridať</button>
    </form>

    <?php
    $file = 'tasks.json';

    // Načítanie úloh
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }
    $tasks = json_decode(file_get_contents($file), true);

    // Pridanie novej úlohy
    if (isset($_POST['add']) && !empty($_POST['task'])) {
        $tasks[] = [
            'id' => time(),
            'text' => htmlspecialchars($_POST['task']),
            'done' => false
        ];
        file_put_contents($file, json_encode($tasks));
        header("Location: index.php");
        exit;
    }

    // Označenie ako hotové
    if (isset($_GET['done'])) {
        foreach ($tasks as &$task) {
            if ($task['id'] == $_GET['done']) {
                $task['done'] = !$task['done'];
                break;
            }
        }
        file_put_contents($file, json_encode($tasks));
        header("Location: index.php");
        exit;
    }

    // Vymazanie úlohy
    if (isset($_GET['delete'])) {
        $tasks = array_filter($tasks, fn($t) => $t['id'] != $_GET['delete']);
        file_put_contents($file, json_encode(array_values($tasks)));
        header("Location: index.php");
        exit;
    }
    ?>
    <p>ahoj</p>

    <ul>
        <?php foreach ($tasks as $task): ?>
            <li class="<?= $task['done'] ? 'done' : '' ?>">
                <span>
                    <a href="?done=<?= $task['id'] ?>" style="text-decoration:none;">
                        <?= $task['done'] ? '✅' : '⬜' ?>
                    </a>
                    <?= $task['text'] ?>
                </span>
                <a href="?delete=<?= $task['id'] ?>" class="delete" onclick="return confirm('Naozaj vymazať?')">✕</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <?php if (empty($tasks)): ?>
        <p style="text-align:center; color:#888;">Zatiaľ žiadne úlohy...</p>
    <?php endif; ?>

</body>
</html>