<?php
// resources.php
session_start();
require 'db_connect.php';

// Determine if we are filtering by type
$type = isset($_GET['type']) ? $_GET['type'] : '';
$valid_types = ['Culinary', 'Educational'];

if ($type !== '' && !in_array($type, $valid_types)) {
    $type = ''; // fallback to all if invalid type
}

// Prepare Query
$query = "
    SELECT r.*, u.username as uploader_name, u.profile_pic 
    FROM resources r
    LEFT JOIN users u ON r.uploaded_by = u.id
";

$params = [];
if ($type !== '') {
    $query .= " WHERE r.resource_type = :type";
    $params[':type'] = $type;
}

$query .= " ORDER BY r.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

require 'navbar.php';
?>

<style>
    .resources-header {
        text-align: center;
        padding: 60px 20px;
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('img/foodback.png') center/cover;
        color: white;
    }
    .resources-header h1 {
        font-size: 3em;
        margin-bottom: 10px;
        color: var(--primary-color);
    }
    .resources-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
    }
    .resource-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        border-top: 5px solid var(--primary-color);
    }
    .resource-card.educational {
        border-top: 5px solid var(--secondary-color);
    }
    .resource-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .resource-content {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .resource-type-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8em;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 15px;
        align-self: flex-start;
    }
    .badge-culinary {
        background: rgba(254, 129, 60, 0.1);
        color: var(--primary-color);
    }
    .badge-educational {
        background: rgba(188, 101, 106, 0.1);
        color: var(--secondary-color);
    }
    .resource-title {
        font-size: 1.4em;
        color: #333;
        margin-bottom: 15px;
        font-weight: 700;
    }
    .resource-desc {
        color: #555;
        font-size: 0.95em;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }
    .resource-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #eee;
        padding-top: 15px;
        margin-top: auto;
    }
    .resource-author {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.9em;
        color: #777;
    }
    .resource-author img {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        object-fit: cover;
    }
    .download-btn {
        background: var(--primary-color);
        color: white;
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 5px;
        font-size: 0.9em;
        transition: background 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .download-btn.edu-btn {
        background: var(--secondary-color);
    }
    .download-btn:hover {
        background: #333;
    }
    .filter-tabs {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin: -25px auto 30px;
        position: relative;
        z-index: 10;
    }
    .filter-tab {
        background: white;
        padding: 12px 25px;
        border-radius: 30px;
        color: #555;
        text-decoration: none;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    .filter-tab:hover {
        color: var(--primary-color);
    }
    .filter-tab.active {
        background: var(--primary-color);
        color: white;
    }
    .filter-tab.active.edu-tab {
        background: var(--secondary-color);
    }
</style>

<div class="resources-header">
    <h1><?php echo $type !== '' ? htmlspecialchars($type) . ' Resources' : 'All Resources'; ?></h1>
    <p>Explore our collection of culinary guides, educational materials, and more.</p>
</div>

<div class="filter-tabs">
    <a href="resources.php" class="filter-tab <?php echo $type === '' ? 'active' : ''; ?>">All Resources</a>
    <a href="resources.php?type=Culinary" class="filter-tab <?php echo $type === 'Culinary' ? 'active' : ''; ?>">
        <i class="fas fa-utensils"></i> Culinary
    </a>
    <a href="resources.php?type=Educational" class="filter-tab edu-tab <?php echo $type === 'Educational' ? 'active edu-tab' : ''; ?>">
        <i class="fas fa-book"></i> Educational
    </a>
</div>

<div class="resources-container">
    <?php if (empty($resources)): ?>
        <p style="text-align:center; grid-column: 1 / -1; font-size: 1.2em; color: #666;">No resources found in this category.</p>
    <?php else: ?>
        <?php foreach ($resources as $resource): ?>
            <?php 
                $isCulinary = $resource['resource_type'] === 'Culinary';
                $badgeClass = $isCulinary ? 'badge-culinary' : 'badge-educational';
                $cardClass = $isCulinary ? '' : 'educational';
                $btnClass = $isCulinary ? '' : 'edu-btn';
                $icon = $isCulinary ? 'fa-utensils' : 'fa-book';
                
                $filePath = $resource['file_path'];
                $isPdf = preg_match('/\.pdf$/i', $filePath);
                $isImage = preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $filePath);
                
                $isYoutube = false;
                $youtubeId = '';
                if (strpos($filePath, 'youtube.com') !== false || strpos($filePath, 'youtu.be') !== false) {
                    $isYoutube = true;
                    if (preg_match('/youtube\.com\/watch\?v=([^\&\?\/]+)/', $filePath, $id)) {
                        $youtubeId = $id[1];
                    } else if (preg_match('/youtu\.be\/([^\&\?\/]+)/', $filePath, $id)) {
                        $youtubeId = $id[1];
                    }
                }
            ?>
            <div class="resource-card <?php echo $cardClass; ?>">
                <div class="resource-content">
                    <div style="display: flex; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
                        <span class="resource-type-badge <?php echo $badgeClass; ?>" style="margin-bottom: 0;">
                            <i class="fas <?php echo $icon; ?>"></i> <?php echo htmlspecialchars($resource['resource_type']); ?>
                        </span>
                        <?php if ($isPdf): ?>
                            <span style="font-size: 0.8em; background: #e74c3c; color: white; padding: 4px 10px; border-radius: 20px; font-weight: 600;"><i class="fas fa-file-pdf"></i> PDF</span>
                        <?php elseif ($isImage): ?>
                            <span style="font-size: 0.8em; background: #2ecc71; color: white; padding: 4px 10px; border-radius: 20px; font-weight: 600;"><i class="fas fa-image"></i> Infographic</span>
                        <?php elseif ($isYoutube): ?>
                            <span style="font-size: 0.8em; background: #c4302b; color: white; padding: 4px 10px; border-radius: 20px; font-weight: 600;"><i class="fab fa-youtube"></i> Video</span>
                        <?php endif; ?>
                    </div>
                    
                    <h3 class="resource-title"><?php echo htmlspecialchars($resource['title']); ?></h3>
                    
                    <?php if ($isYoutube && $youtubeId): ?>
                        <div style="margin-bottom: 15px; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/<?php echo $youtubeId; ?>" frameborder="0" allowfullscreen></iframe>
                        </div>
                    <?php elseif ($isImage): ?>
                        <div style="margin-bottom: 15px; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); max-height: 200px; display: flex; align-items: center; justify-content: center; background: #f9f9f9;">
                            <img src="<?php echo htmlspecialchars($filePath); ?>" style="width: 100%; height: auto; object-fit: cover;" alt="Infographic">
                        </div>
                    <?php endif; ?>
                    
                    <p class="resource-desc">
                        <?php echo nl2br(htmlspecialchars($resource['description'])); ?>
                    </p>
                    
                    <div class="resource-footer">
                        <div class="resource-author">
                            <?php if (!empty($resource['profile_pic'])): ?>
                                <img src="uploads/profiles/<?php echo htmlspecialchars($resource['profile_pic']); ?>" alt="User">
                            <?php else: ?>
                                <div style="width: 30px; height: 30px; border-radius: 50%; background: #ccc; display: flex; align-items: center; justify-content: center; color: white;">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                            <span><?php echo htmlspecialchars($resource['uploader_name']); ?></span>
                        </div>
                        
                        <?php if ($isYoutube): ?>
                            <a href="<?php echo htmlspecialchars($resource['file_path']); ?>" class="download-btn <?php echo $btnClass; ?>" target="_blank">
                                <i class="fab fa-youtube"></i> Watch
                            </a>
                        <?php else: ?>
                            <a href="<?php echo htmlspecialchars($resource['file_path']); ?>" class="download-btn <?php echo $btnClass; ?>" download target="_blank">
                                <i class="fas fa-download"></i> Download
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
