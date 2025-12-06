<?php
/**
 * Audio Directory Browser
 * Simple PHP file browser for audio files
 */

// Configuration
$audioDir = __DIR__;
$allowedExtensions = ['mp3', 'wav', 'ogg', 'flac', 'm4a', 'aac', 'wma'];
$pageTitle = 'Audio Files';

// Get all audio files
function getAudioFiles($dir, $extensions) {
    $files = [];
    if (!is_dir($dir)) {
        return $files;
    }

    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item == '.' || $item == '..') continue;

        $path = $dir . '/' . $item;
        if (is_file($path)) {
            $ext = strtolower(pathinfo($item, PATHINFO_EXTENSION));
            if (in_array($ext, $extensions)) {
                $files[] = [
                    'name' => $item,
                    'size' => filesize($path),
                    'modified' => filemtime($path),
                    'ext' => $ext
                ];
            }
        }
    }

    // Sort by name
    usort($files, function($a, $b) {
        return strcasecmp($a['name'], $b['name']);
    });

    return $files;
}

// Format file size
function formatSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $factor = floor((strlen($bytes) - 1) / 3);
    return sprintf("%.2f", $bytes / pow(1024, $factor)) . ' ' . $units[$factor];
}

// Handle file download
if (isset($_GET['download'])) {
    $file = basename($_GET['download']);
    $filepath = $audioDir . '/' . $file;

    if (file_exists($filepath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        header('Content-Length: ' . filesize($filepath));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        readfile($filepath);
        exit;
    }
}

$audioFiles = getAudioFiles($audioDir, $allowedExtensions);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1em;
        }

        .content {
            padding: 30px;
        }

        .stats {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
            padding: 10px;
        }

        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #667eea;
        }

        .stat-label {
            color: #6c757d;
            margin-top: 5px;
        }

        .file-list {
            list-style: none;
        }

        .file-item {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            margin-bottom: 15px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .file-item:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }

        .file-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .file-name {
            font-size: 1.2em;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            min-width: 200px;
        }

        .file-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.8em;
        }

        .file-info {
            display: flex;
            gap: 20px;
            color: #6c757d;
            font-size: 0.9em;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .file-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-play {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-play:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-download {
            background: #28a745;
            color: white;
        }

        .btn-download:hover {
            background: #218838;
            transform: scale(1.05);
        }

        audio {
            width: 100%;
            margin-top: 10px;
            display: none;
        }

        audio.active {
            display: block;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-state svg {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.8em;
            }

            .file-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .file-actions {
                width: 100%;
            }

            .btn {
                flex: 1;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎵 <?php echo htmlspecialchars($pageTitle); ?></h1>
            <p>Browse and play audio files</p>
        </div>

        <div class="content">
            <?php if (count($audioFiles) > 0): ?>
                <div class="stats">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo count($audioFiles); ?></div>
                        <div class="stat-label">Audio Files</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">
                            <?php
                            $totalSize = array_sum(array_column($audioFiles, 'size'));
                            echo formatSize($totalSize);
                            ?>
                        </div>
                        <div class="stat-label">Total Size</div>
                    </div>
                </div>

                <ul class="file-list">
                    <?php foreach ($audioFiles as $index => $file): ?>
                        <li class="file-item">
                            <div class="file-header">
                                <div class="file-name">
                                    <div class="file-icon"><?php echo strtoupper($file['ext']); ?></div>
                                    <span><?php echo htmlspecialchars($file['name']); ?></span>
                                </div>
                            </div>

                            <div class="file-info">
                                <span>📦 <?php echo formatSize($file['size']); ?></span>
                                <span>📅 <?php echo date('Y-m-d H:i', $file['modified']); ?></span>
                            </div>

                            <div class="file-actions">
                                <button class="btn btn-play" onclick="togglePlay('audio-<?php echo $index; ?>', this)">
                                    ▶️ Play
                                </button>
                                <a href="?download=<?php echo urlencode($file['name']); ?>" class="btn btn-download">
                                    ⬇️ Download
                                </a>
                            </div>

                            <audio id="audio-<?php echo $index; ?>" controls preload="none">
                                <source src="<?php echo htmlspecialchars($file['name']); ?>" type="audio/<?php echo $file['ext'] === 'mp3' ? 'mpeg' : $file['ext']; ?>">
                                Your browser does not support the audio element.
                            </audio>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="empty-state">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                    </svg>
                    <h2>No Audio Files Found</h2>
                    <p>Upload some audio files to get started!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        let currentAudio = null;

        function togglePlay(audioId, button) {
            const audio = document.getElementById(audioId);
            const allAudios = document.querySelectorAll('audio');
            const allButtons = document.querySelectorAll('.btn-play');

            // Pause all other audios
            allAudios.forEach(a => {
                if (a.id !== audioId) {
                    a.pause();
                    a.classList.remove('active');
                }
            });

            // Reset all button texts
            allButtons.forEach(b => {
                if (b !== button) {
                    b.innerHTML = '▶️ Play';
                }
            });

            // Toggle current audio
            if (audio.paused) {
                audio.play();
                audio.classList.add('active');
                button.innerHTML = '⏸️ Pause';
            } else {
                audio.pause();
                audio.classList.remove('active');
                button.innerHTML = '▶️ Play';
            }

            // Update button when audio ends
            audio.onended = function() {
                audio.classList.remove('active');
                button.innerHTML = '▶️ Play';
            };
        }
    </script>
</body>
</html>
