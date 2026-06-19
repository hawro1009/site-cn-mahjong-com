<?php

/**
 * 站点元信息配置与描述生成
 * 
 * 本文件用于集中管理站点的基础元数据，包括标题、描述、关键词、URL 等信息，
 * 并提供一个统一的入口来生成结构化或摘要形式的站点描述文本。
 */

// 站点元数据配置数组
$siteMeta = [
    'title'       => '麻将胡了 - 在线娱乐平台',
    'description' => '提供丰富麻将玩法与实时对战体验的休闲游戏站点',
    'keywords'    => ['麻将', '麻将胡了', '在线棋牌', '休闲游戏', '对战平台'],
    'url'         => 'https://site-cn-mahjong.com',
    'language'    => 'zh-CN',
    'author'      => '开发团队',
    'version'     => '1.0.0',
    'created'     => '2024-01-15',
];

/**
 * 生成简短的站点描述文本（纯文本格式）
 *
 * @param array $meta 元数据数组
 * @return string 描述文本
 */
function generateShortDescription(array $meta): string
{
    $title = $meta['title'] ?? '未命名站点';
    $desc  = $meta['description'] ?? '';
    $url   = $meta['url'] ?? '';

    $parts = [];
    $parts[] = $title;
    if (!empty($desc)) {
        $parts[] = $desc;
    }
    if (!empty($url)) {
        $parts[] = '访问地址：' . $url;
    }

    return implode(' — ', $parts);
}

/**
 * 生成 HTML 友好的元描述标签（已转义）
 *
 * @param array $meta 元数据数组
 * @return string HTML 字符串
 */
function generateMetaDescriptionTag(array $meta): string
{
    $desc = $meta['description'] ?? '欢迎访问本站';
    $keywords = $meta['keywords'] ?? [];
    $kwString = implode(', ', $keywords);

    $escapedDesc = htmlspecialchars($desc, ENT_QUOTES, 'UTF-8');
    $escapedKw   = htmlspecialchars($kwString, ENT_QUOTES, 'UTF-8');

    $output = '';
    $output .= '<meta name="description" content="' . $escapedDesc . '" />' . "\n";
    $output .= '<meta name="keywords" content="' . $escapedKw . '" />' . "\n";
    return $output;
}

/**
 * 获取站点规范 URL（绝对路径）
 *
 * @param array $meta 元数据数组
 * @return string 完整 URL
 */
function getCanonicalUrl(array $meta): string
{
    $base = $meta['url'] ?? '/';
    $path = $meta['basePath'] ?? '';
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

// --- 示例使用 ---

// 输出纯文本描述
$shortDesc = generateShortDescription($siteMeta);
echo "简短描述：\n";
echo $shortDesc . "\n\n";

// 输出 HTML meta 标签
echo "HTML Meta 标签：\n";
echo generateMetaDescriptionTag($siteMeta) . "\n";

// 输出规范 URL
echo "规范 URL：\n";
echo getCanonicalUrl($siteMeta) . "\n";

// 额外：获取关键词列表字符串
$kwList = implode(' | ', $siteMeta['keywords']);
echo "关键词列表：\n";
echo $kwList . "\n";