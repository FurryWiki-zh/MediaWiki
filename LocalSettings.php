<?php
## 防止外部执行 PHP
if ( !defined( 'MEDIAWIKI' ) ) {
	exit;
}

## PHP stream 用户代理（MediaWiki HTTP 客户端 UA 由 $wgHTTPUserAgentContact/CanonicalServer 生成）
ini_set( 'user_agent', 'FurryWiki/1.0 (https://furrywiki.org.cn)' );

## 路径与缓存目录
$furryWikiSettingsPath = "/www/wwwroot/mw-utils/FurryWiki-Settings";
$furryWikiExtensionsPath = "/www/wwwroot/mw-utils/FurryWiki-Extensions";
$furryWikiSkinsPath = "/www/wwwroot/mw-utils/FurryWiki-Skins";
$wgCacheDirectory = "$IP/cache";

## 站点名称
$wgSitename = "福瑞百科";

## 站点语言、变体与时区
$wgLanguageCode = "zh";
$wgDefaultLanguageVariant = "zh-cn";
$wgLocaltimezone = "Asia/Shanghai";
date_default_timezone_set( $wgLocaltimezone );

// 分类按拼音排序（1.46+ 内置 PinyinCollation）。
// 前置条件：php-intl 扩展且 ICU 支持拼音排序；首次启用需执行 maintenance/updateCollation.php 重建 cl_sortkey。
if ( class_exists( Collator::class ) && Collator::create( 'zh@collation=pinyin' ) ) {
	$wgCategoryCollation = 'pinyin-zh';
}

## 站点地址与 HTTPS
// $wgServer 使用协议相对地址，$wgSecureLogin 才能真正生效（1.47 Setup.php 要求）；
// $wgCanonicalServer 固定为 HTTPS，供规范链接、邮件和 HTTP User-Agent 使用。
$wgServer = "//furrywiki.org.cn";
$wgCanonicalServer = "https://furrywiki.org.cn";
$wgSecureLogin = true;

## 脚本目录与短链接
$wgScriptPath = "";
$wgArticlePath = "/wiki/$1";
// 启用 /zh-cn/... 等语言变体路径，不同变体使用不同 URL。
$wgVariantArticlePath = "/$2/$1";
$wgUsePathInfo = true;
$wgResourceBasePath = $wgScriptPath;

## SEO 与站点地图
$wgEnableCanonicalServerLink = true;
$wgSitemapNamespaces = [
	0,
	4,  // Project
	6,  // File
	12, // Help
	14, // Category
];

## 移动端图标与静态资源
$wgAppleTouchIcon = "https://image.furrywiki.org.cn/resources/apple-touch-icon.png";
$wgUseSiteJs = true;
$wgUseSiteCss = true;

## 站点 Logo 与 favicon
$wgLogos = [
	'1x' => "https://image.furrywiki.org.cn/2/27/%E7%A6%8F%E7%91%9E%E7%99%BE%E7%A7%91%E7%BE%BD%E6%AF%9B%E6%A0%87%E8%AF%86.svg",
	'1.5x' => "https://image.furrywiki.org.cn/2/27/%E7%A6%8F%E7%91%9E%E7%99%BE%E7%A7%91%E7%BE%BD%E6%AF%9B%E6%A0%87%E8%AF%86.svg",
	'2x' => "https://image.furrywiki.org.cn/2/27/%E7%A6%8F%E7%91%9E%E7%99%BE%E7%A7%91%E7%BE%BD%E6%AF%9B%E6%A0%87%E8%AF%86.svg",
	'icon' => "https://image.furrywiki.org.cn/2/27/%E7%A6%8F%E7%91%9E%E7%99%BE%E7%A7%91%E7%BE%BD%E6%AF%9B%E6%A0%87%E8%AF%86.svg",
	'svg' => "https://image.furrywiki.org.cn/2/27/%E7%A6%8F%E7%91%9E%E7%99%BE%E7%A7%91%E7%BE%BD%E6%AF%9B%E6%A0%87%E8%AF%86.svg",
];
$wgFavicon = "https://furrywiki.org.cn/favicon.ico";

## 资源上限与内存
// 单位 KiB；4096 KiB = 4 MiB，与 LoadExtensions 中 Parsoid wt2html 上限一致。
$wgMaxArticleSize = 4096;
// API 最大返回大小，需不小于 $wgMaxArticleSize * 1024；16 MiB 兼顾大查询与内存占用。
$wgAPIMaxResultSize = 16 * 1024 * 1024;
// MediaWiki 运行所需的最低内存；低于此值时核心会尝试提高 PHP memory_limit。
$wgMemoryLimit = "512M";

## Git 版本显示
$wgGitRepositoryViewers['https://ghfast\.top/https://github\.com/(.*?)(\.git)?'] = 'https://github.com/$1/commit/%H';
$wgGitRepositoryViewers['https://gitee\.com/(.*?)(\.git)?'] = 'https://gitee.com/$1/commit/%H';
$wgGitRepositoryViewers['https://git.qiuwen.net.cn/(.*?)(.git)?'] = 'https://git.qiuwen.net.cn/$1/commit/%H';

## 邮件系统
require_once "$furryWikiSettingsPath/EmailSmtpPassword.php";
$wgEnableEmail = true;
$wgEnableUserEmail = true; // 用户可调整
$wgAllowHTMLEmail = true;
$wgEmergencyContact = "zorua@vip.qq.com";
$wgPasswordSender = "no-reply@notice.furrywiki.org.cn";
$wgEnotifUserTalk = true; // 用户可调整
$wgEnotifWatchlist = true; // 用户可调整
$wgEmailAuthentication = true;
$wgUserEmailConfirmationTokenExpiry = 60 * 60 * 24; // 1 day
$wgEmailConfirmToEdit = true;

## 数据库设置
require_once "$furryWikiSettingsPath/DBPassword.php";

## 缓存设置
// 主缓存、解析缓存、消息缓存使用本机共享内存（APCu）；会话缓存使用 Memcached。
$wgMainCacheType = CACHE_ACCEL;
$wgMainStash = 'redis-local';
$wgParserCacheType = CACHE_ACCEL;
$wgMessageCacheType = CACHE_ACCEL;
$wgSessionCacheType = CACHE_MEMCACHED;
$wgMemCachedPersistent = true;

// 解析缓存保留 7 天，编辑时自动失效。
$wgParserCacheExpireTime = 60 * 60 * 24 * 7; // 7 days

// 侧边栏缓存保留 7 天。
$wgEnableSidebarCache = true;
$wgSidebarCacheExpiry = 60 * 60 * 24 * 7; // 7 days

// 本地消息缓存（使用 APC/APCu）。
$wgUseLocalMessageCache = true;

// l10n 缓存：静态 PHP 数组文件；manualRecache 时需手动运行 rebuildLocalisationCache.php。
// 此处必须增量赋值：LocalSettings.php 会整体替换全局变量，缺少 class 键会使
// ServiceWiring 中 `new $conf['class'](…)` 抛出致命错误，并产生 storeClass 未定义警告。
$wgLocalisationCacheConf['store'] = 'array';
$wgLocalisationCacheConf['storeDirectory'] = "$wgCacheDirectory/l10n";
$wgLocalisationCacheConf['manualRecache'] = true;

// ResourceLoader 缓存控制：版本化资源 30 天，未版本化 5 分钟。
$wgResourceLoaderMaxage = [
	'versioned' => 30 * 24 * 60 * 60, // 30 days
	'unversioned' => 5 * 60 // 5 minutes
];

## 文件缓存与 CDN
// 文件缓存将匿名用户页面缓存在本地（与 l10n/gitinfo 分目录存放）。
$wgUseFileCache = false;
$wgFileCacheDirectory = "$wgCacheDirectory/filecache";
$wgUseGzip = true; // 文件缓存使用 gzip（需 zlib）

// 腾讯云 EdgeOne 的真实客户端 IP 已由源站 Nginx 通过 real_ip_header EO-Client-IP 写入 REMOTE_ADDR，
// MediaWiki 直接使用 REMOTE_ADDR，无需信任任意代理的 X-Forwarded-For。
$wgUseCdn = true;

## 性能模式
$wgMiserMode = true;

## 文件上传与媒体
// 上传大小还受 PHP upload_max_filesize / post_max_size 限制。
$wgEnableUploads = true;
$wgAllowCopyUploads = true;
$wgCopyUploadsFromSpecialUpload = true;
$wgUseImageMagick = true;
$wgMaxUploadSize = [
	'*' => 750 * 1024 * 1024, // 750 MB
	'url' => 1024 * 1024 * 1024, // 1 GB
];
$wgDefaultUserOptions['imagesize'] = 2;
$wgResponsiveImages = true;
$wgNativeImageLazyLoading = true;
$wgFileExtensions = array_merge(
	$wgFileExtensions, [
		'svg', 'pdf', 'mp4',
	]
);
$wgSVGConverter = 'rsvg';
$wgSVGMaxSize = 4096;
// Thumbro 接管位图缩略图时会绕过核心上限；此值作为回退保护，100 MP 覆盖超大图。
$wgMaxImageArea = 100_000_000; // 100 MP
$wgMaxAnimatedGifArea = 100_000_000; // 100 MP
$wgUseInstantCommons = false; // 不使用维基共享资源
$wgPingback = false; // 不向 WMF 上报
$wgUploadNavigationUrl = '/wiki/Special:UploadWizard';
$wgForeignUploadTargets = [];

## SecretKeys
require_once "$furryWikiSettingsPath/SecretKeys.php";

// 修改此值会使所有现有会话失效。
$wgAuthenticationTokenVersion = "1";

## 版权声明
$wgRightsUrl = "https://creativecommons.org/licenses/by-sa/4.0/deed.zh-hans";
$wgRightsText = "知识共享：署名-相同方式共享 4.0";
$wgRightsIcon = "$wgResourceBasePath/resources/assets/cc-by-sa.svg";

## Diff 与编辑恢复
$wgDiffEngine = "wikidiff2"; // 需已安装 wikidiff2 PHP 扩展
$wgEnableEditRecovery = true;
$wgEditRecoveryExpiry = 60 * 60 * 24 * 7; // 7 days

## API 与安全
$wgApiFrameOptions = 'SAMEORIGIN'; // 允许同源嵌入，供小工具/小部件使用
$wgShowExceptionDetails = true; // 按运维要求保留异常堆栈输出
$wgAllowUserJs = true;
$wgAllowUserCss = true;
$wgAllowSiteCSSOnRestrictedPages = true; // 允许受限页面加载站点 CSS

## 编辑、权限与导入
$wgPFEnableStringFunctions = true; // ParserFunctions 字符串函数（需在扩展加载前设置）
$wgFixDoubleRedirects = true; // 修复页面移动产生的双重重定向（风险已知，保留）

// 工作队列：由 cron 定时执行 maintenance/runJobs.php，不占用用户请求。
// 前置条件：服务器需配置定时任务（建议配合 flock 避免重复运行）。
$wgJobRunRate = 0;

// 用户偏好默认不监视页面。
$wgDefaultUserOptions['watchdefault'] = 0;

// RateLimit 频率限制：[次数, 秒]。
$wgRateLimits['edit']['user'] = [ 30, 30 ];
$wgRateLimits['create']['user'] = [ 30, 30 ];

// 条目底部署名作者数量。
$wgMaxCredits = 3;

// 密码策略。
$wgPasswordDefault = 'argon2';
$wgPasswordPolicy['policies']['default']['MinimalPasswordLength'] = 8;
$wgPasswordPolicy['policies']['default']['MaximalPasswordLength'] = 128;

// 允许的跨 wiki 导入来源。
$wgImportSources = [
	'ysarchives',
	'wikifur-zh',
];

// 项目命名空间别名。
require_once "$furryWikiSettingsPath/NameSpaces.php";

// 扩展（ParserFunctions 字符串函数等设置需在加载前生效）。
$wgExtensionDirectory = $furryWikiExtensionsPath;
require_once "$furryWikiExtensionsPath/LoadExtensions.php";

// 用户组与保护级别。
$wgAvailableRights[] = 'officialprotected';
$wgRestrictionLevels[] = 'officialprotected';
$wgAvailableRights[] = 'templateeditor';
$wgRestrictionLevels[] = 'templateeditor';
require_once "$furryWikiSettingsPath/UserRights.php";

## 页脚
// 核心会根据 $wgRightsIcon/$wgRightsUrl/$wgRightsText 自动生成版权图标；
// 页脚链接统一使用本地 Title URL，保留原有消息键与链接位置。
$wgHooks['SkinAddFooterLinks'][] = static function ( \MediaWiki\Skin\Skin $skin, string $key, array &$footerlinks ): void {
	if ( $key === 'info' ) {
		$footerlinks['extra-info'] = \MediaWiki\Html\Html::element(
			'p', [], $skin->msg( 'copyright-info' )->text()
		);
		$footerlinks['disclaimer-info'] = \MediaWiki\Html\Html::element(
			'p', [], $skin->msg( 'disclaimer-info' )->text()
		);
	} elseif ( $key === 'places' ) {
		$links = [
			'TOS' => [ 'FurryWiki:用户协议', 'TOS-footer' ],
			'copyrightfooterlink' => [ 'FurryWiki:著作权条例', 'copyright-footerlink' ],
			'gongyue' => [ 'FurryWiki:百科章程', 'gongyue-info' ],
			'version' => [ 'Special:Version', 'version-info' ],
			'REPORT' => [ 'FurryWiki:REPORT', 'REPORT' ],
		];
		foreach ( $links as $id => [ $page, $msgKey ] ) {
			$title = \MediaWiki\Title\Title::newFromText( $page );
			if ( $title ) {
				$footerlinks[$id] = \MediaWiki\Html\Html::element(
					'a',
					[ 'href' => $title->getLinkURL() ],
					$skin->msg( $msgKey )->text()
				);
			}
		}
	}
};

## 皮肤加载（放在扩展之后，确保 SandboxLink、BetaFeatures 等已加载）
$wgStyleDirectory = $furryWikiSkinsPath;
require_once "$furryWikiSkinsPath/LoadSkins.php";

## 调试
// 性能剖析：访问 ?forceprofile=1 生成 speedscope 日志（需 excimer 扩展），默认不启用。
/*
if ( extension_loaded( 'excimer' ) && isset( $_GET['forceprofile'] ) ) {
	$excimer = new ExcimerProfiler();
	$excimer->setPeriod( 0.001 ); // 1ms
	$excimer->setEventType( EXCIMER_REAL );
	$excimer->start();
	register_shutdown_function( static function () use ( $excimer ) {
		$excimer->stop();
		$data = $excimer->getLog()->getSpeedscopeData();
		$data['profiles'][0]['name'] = $_SERVER['REQUEST_URI'];
		file_put_contents(
			"$wgCacheDirectory/speedscope-" . ( new DateTime )->format( 'Y-m-d_His_v' ) . '-' . MW_ENTRY_POINT . '.json',
			json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		);
	} );
}
*/
