[Overview](../../README.md) / [Layers](../../layers.md) / Layer 95

# Layer 95

Compared with layer 93

* Date : 2019-03-12
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/13a9b967e99192d52e2b9663d60a9e25804af362/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 93](../../layer/93/README.md)
* Next : [Layer 96](../../layer/96/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/95/](https://tl.liveproto.dev/layer/95/)

## Methods `+1 ~8`

### Added 1

```diff
+ account.resetWallPapers#bb3b9804 = Bool;
```

[`account.resetWallPapers`](../../method/account.resetWallPapers/README.md)

### Changed 8

```diff
- account.installWallPaper#4a0378ce wallpaper:InputWallPaper = Bool;
+ account.installWallPaper#feed5769 wallpaper:InputWallPaper settings:WallPaperSettings = Bool;
- account.saveWallPaper#189581b3 wallpaper:InputWallPaper unsave:Bool = Bool;
+ account.saveWallPaper#6c5a5b37 wallpaper:InputWallPaper unsave:Bool settings:WallPaperSettings = Bool;
- account.sendChangePhoneCode#8e57deb flags:# allow_flashcall:flags.0?true phone_number:string current_number:flags.0?Bool = auth.SentCode;
+ account.sendChangePhoneCode#82574ae5 phone_number:string settings:CodeSettings = auth.SentCode;
- account.sendConfirmPhoneCode#1516d7bd flags:# allow_flashcall:flags.0?true hash:string current_number:flags.0?Bool = auth.SentCode;
+ account.sendConfirmPhoneCode#1b3faa88 hash:string settings:CodeSettings = auth.SentCode;
- account.sendVerifyPhoneCode#823380b4 flags:# allow_flashcall:flags.0?true phone_number:string current_number:flags.0?Bool = auth.SentCode;
+ account.sendVerifyPhoneCode#a5a356f9 phone_number:string settings:CodeSettings = auth.SentCode;
- account.uploadWallPaper#c7ba9b4d file:InputFile mime_type:string = WallPaper;
+ account.uploadWallPaper#dd853661 file:InputFile mime_type:string settings:WallPaperSettings = WallPaper;
- auth.sendCode#86aef0ec flags:# allow_flashcall:flags.0?true phone_number:string current_number:flags.0?Bool api_id:int api_hash:string = auth.SentCode;
+ auth.sendCode#a677244f phone_number:string api_id:int api_hash:string settings:CodeSettings = auth.SentCode;
- langpack.getDifference#9d51e814 lang_code:string from_version:int = LangPackDifference;
+ langpack.getDifference#cd984aa5 lang_pack:string lang_code:string from_version:int = LangPackDifference;
```

[`account.installWallPaper`](../../method/account.installWallPaper/README.md) , [`account.saveWallPaper`](../../method/account.saveWallPaper/README.md) , [`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md) , [`account.uploadWallPaper`](../../method/account.uploadWallPaper/README.md) , [`auth.sendCode`](../../method/auth.sendCode/README.md) , [`langpack.getDifference`](../../method/langpack.getDifference/README.md)

## Constructors `+2 ~2`

### Added 2

```diff
+ codeSettings#302f59f3 flags:# allow_flashcall:flags.0?true current_number:flags.1?true app_hash_persistent:flags.2?true app_hash:flags.3?string = CodeSettings;
+ wallPaperSettings#a12f40b8 flags:# blur:flags.1?true motion:flags.2?true background_color:flags.0?int intensity:flags.3?int = WallPaperSettings;
```

[`codeSettings`](../../constructor/codeSettings/README.md) , [`wallPaperSettings`](../../constructor/wallPaperSettings/README.md)

### Changed 2

```diff
- user#2e13f4c3 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true id:int access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?string bot_inline_placeholder:flags.19?string lang_code:flags.22?string = User;
+ user#2e13f4c3 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true id:int access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?string bot_inline_placeholder:flags.19?string lang_code:flags.22?string = User;
- wallPaper#f04f91ec id:long flags:# creator:flags.0?true default:flags.1?true access_hash:long slug:string document:Document = WallPaper;
+ wallPaper#a437c3ed id:long flags:# creator:flags.0?true default:flags.1?true pattern:flags.3?true dark:flags.4?true access_hash:long slug:string document:Document settings:flags.2?WallPaperSettings = WallPaper;
```

[`user`](../../constructor/user/README.md) , [`wallPaper`](../../constructor/wallPaper/README.md)

## Types `+2`

### Added 2

[`CodeSettings`](../../type/CodeSettings/README.md) , [`WallPaperSettings`](../../type/WallPaperSettings/README.md)
