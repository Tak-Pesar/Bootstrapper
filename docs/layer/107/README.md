[Overview](../../README.md) / [Layers](../../layers.md) / Layer 107

# Layer 107

Compared with layer 106

* Date : 2019-12-29
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/66204bae95f8ba4e9da0495d04ee7f0468531e7b/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 106](../../layer/106/README.md)
* Next : [Layer 108](../../layer/108/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/107/](https://tl.liveproto.dev/layer/107/)

## Methods `+7 ~2`

### Added 7

```diff
+ account.getContentSettings#8b9b4dae = account.ContentSettings;
+ account.getMultiWallPapers#65ad71dc wallpapers:Vector<InputWallPaper> = Vector<WallPaper>;
+ account.setContentSettings#b574b16b flags:# sensitive_enabled:flags.0?true = Bool;
+ auth.acceptLoginToken#e894ad4d token:bytes = Authorization;
+ auth.exportLoginToken#b1b41517 api_id:int api_hash:string except_ids:Vector<int> = auth.LoginToken;
+ auth.importLoginToken#95ac5ce4 token:bytes = auth.LoginToken;
+ channels.getInactiveChannels#11e831ee = messages.InactiveChats;
```

[`account.getContentSettings`](../../method/account.getContentSettings/README.md) , [`account.getMultiWallPapers`](../../method/account.getMultiWallPapers/README.md) , [`account.setContentSettings`](../../method/account.setContentSettings/README.md) , [`auth.acceptLoginToken`](../../method/auth.acceptLoginToken/README.md) , [`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md) , [`auth.importLoginToken`](../../method/auth.importLoginToken/README.md) , [`channels.getInactiveChannels`](../../method/channels.getInactiveChannels/README.md)

### Changed 2

```diff
- account.createTheme#2b7ffd7f slug:string title:string document:InputDocument = Theme;
+ account.createTheme#8432c21f flags:# slug:string title:string document:flags.2?InputDocument settings:flags.3?InputThemeSettings = Theme;
- account.updateTheme#3b8ea202 flags:# format:string theme:InputTheme slug:flags.0?string title:flags.1?string document:flags.2?InputDocument = Theme;
+ account.updateTheme#5cb367d5 flags:# format:string theme:InputTheme slug:flags.0?string title:flags.1?string document:flags.2?InputDocument settings:flags.3?InputThemeSettings = Theme;
```

[`account.createTheme`](../../method/account.createTheme/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md)

## Constructors `+18 ~3`

### Added 18

```diff
+ account.contentSettings#57e28221 flags:# sensitive_enabled:flags.0?true sensitive_can_change:flags.1?true = account.ContentSettings;
+ auth.loginToken#629f1980 expires:int token:bytes = auth.LoginToken;
+ auth.loginTokenMigrateTo#68e9916 dc_id:int token:bytes = auth.LoginToken;
+ auth.loginTokenSuccess#390d5c5e authorization:auth.Authorization = auth.LoginToken;
+ baseThemeArctic#5b11125a = BaseTheme;
+ baseThemeClassic#c3a12462 = BaseTheme;
+ baseThemeDay#fbd81688 = BaseTheme;
+ baseThemeNight#b7b31ea8 = BaseTheme;
+ baseThemeTinted#6d5f77ee = BaseTheme;
+ bind_auth_key_inner#75a3f765 nonce:long temp_auth_key_id:long perm_auth_key_id:long temp_session_id:long expires_at:int = BindAuthKeyInner;
+ inputPhotoLegacyFileLocation#d83466f3 id:long access_hash:long file_reference:bytes volume_id:long local_id:int secret:long = InputFileLocation;
+ inputThemeSettings#bd507cd1 flags:# base_theme:BaseTheme accent_color:int message_top_color:flags.0?int message_bottom_color:flags.0?int wallpaper:flags.1?InputWallPaper wallpaper_settings:flags.1?WallPaperSettings = InputThemeSettings;
+ inputWallPaperNoFile#8427bbac = InputWallPaper;
+ messages.inactiveChats#a927fec5 dates:Vector<int> chats:Vector<Chat> users:Vector<User> = messages.InactiveChats;
+ themeSettings#9c14984a flags:# base_theme:BaseTheme accent_color:int message_top_color:flags.0?int message_bottom_color:flags.0?int wallpaper:flags.1?WallPaper = ThemeSettings;
+ updateGeoLiveViewed#871fb939 peer:Peer msg_id:int = Update;
+ updateLoginToken#564fe691 = Update;
+ wallPaperNoFile#8af40b25 flags:# default:flags.1?true dark:flags.4?true settings:flags.2?WallPaperSettings = WallPaper;
```

[`account.contentSettings`](../../constructor/account.contentSettings/README.md) , [`auth.loginToken`](../../constructor/auth.loginToken/README.md) , [`auth.loginTokenMigrateTo`](../../constructor/auth.loginTokenMigrateTo/README.md) , [`auth.loginTokenSuccess`](../../constructor/auth.loginTokenSuccess/README.md) , [`baseThemeArctic`](../../constructor/baseThemeArctic/README.md) , [`baseThemeClassic`](../../constructor/baseThemeClassic/README.md) , [`baseThemeDay`](../../constructor/baseThemeDay/README.md) , [`baseThemeNight`](../../constructor/baseThemeNight/README.md) , [`baseThemeTinted`](../../constructor/baseThemeTinted/README.md) , [`bind_auth_key_inner`](../../constructor/bind_auth_key_inner/README.md) , [`inputPhotoLegacyFileLocation`](../../constructor/inputPhotoLegacyFileLocation/README.md) , [`inputThemeSettings`](../../constructor/inputThemeSettings/README.md) , [`inputWallPaperNoFile`](../../constructor/inputWallPaperNoFile/README.md) , [`messages.inactiveChats`](../../constructor/messages.inactiveChats/README.md) , [`themeSettings`](../../constructor/themeSettings/README.md) , [`updateGeoLiveViewed`](../../constructor/updateGeoLiveViewed/README.md) , [`updateLoginToken`](../../constructor/updateLoginToken/README.md) , [`wallPaperNoFile`](../../constructor/wallPaperNoFile/README.md)

### Changed 3

```diff
- autoDownloadSettings#d246fd47 flags:# disabled:flags.0?true video_preload_large:flags.1?true audio_preload_next:flags.2?true phonecalls_less_data:flags.3?true photo_size_max:int video_size_max:int file_size_max:int = AutoDownloadSettings;
+ autoDownloadSettings#e04232f3 flags:# disabled:flags.0?true video_preload_large:flags.1?true audio_preload_next:flags.2?true phonecalls_less_data:flags.3?true photo_size_max:int video_size_max:int file_size_max:int video_upload_maxbitrate:int = AutoDownloadSettings;
- theme#f7d90ce0 flags:# creator:flags.0?true default:flags.1?true id:long access_hash:long slug:string title:string document:flags.2?Document installs_count:int = Theme;
+ theme#28f1114 flags:# creator:flags.0?true default:flags.1?true id:long access_hash:long slug:string title:string document:flags.2?Document settings:flags.3?ThemeSettings installs_count:int = Theme;
- wallPaperSettings#a12f40b8 flags:# blur:flags.1?true motion:flags.2?true background_color:flags.0?int intensity:flags.3?int = WallPaperSettings;
+ wallPaperSettings#5086cf8 flags:# blur:flags.1?true motion:flags.2?true background_color:flags.0?int second_background_color:flags.4?int intensity:flags.3?int rotation:flags.4?int = WallPaperSettings;
```

[`autoDownloadSettings`](../../constructor/autoDownloadSettings/README.md) , [`theme`](../../constructor/theme/README.md) , [`wallPaperSettings`](../../constructor/wallPaperSettings/README.md)

## Types `+7`

### Added 7

[`account.ContentSettings`](../../type/account.ContentSettings/README.md) , [`auth.LoginToken`](../../type/auth.LoginToken/README.md) , [`BaseTheme`](../../type/BaseTheme/README.md) , [`BindAuthKeyInner`](../../type/BindAuthKeyInner/README.md) , [`InputThemeSettings`](../../type/InputThemeSettings/README.md) , [`messages.InactiveChats`](../../type/messages.InactiveChats/README.md) , [`ThemeSettings`](../../type/ThemeSettings/README.md)
