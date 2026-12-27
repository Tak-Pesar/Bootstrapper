[Overview](../../README.md) / [Layers](../../layers.md) / Layer 89

# Layer 89

Compared with layer 88

* Date : 2018-11-20
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/155b8f1c45960edefe5c7a40c031dd716aa63f2a/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 88](../../layer/88/README.md)
* Next : [Layer 90](../../layer/90/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/89/](https://tl.liveproto.dev/layer/89/)

## Methods `+6`

### Added 6

```diff
+ account.cancelPasswordEmail#c1cbd5b6 = Bool;
+ account.confirmPasswordEmail#8fdf1920 code:string = Bool;
+ account.resendPasswordEmail#7a7f2a15 = Bool;
+ help.editUserInfo#66b91b70 user_id:InputUser message:string entities:Vector<MessageEntity> = help.UserInfo;
+ help.getSupportName#d360e72c = help.SupportName;
+ help.getUserInfo#38a08d3 user_id:InputUser = help.UserInfo;
```

[`account.cancelPasswordEmail`](../../method/account.cancelPasswordEmail/README.md) , [`account.confirmPasswordEmail`](../../method/account.confirmPasswordEmail/README.md) , [`account.resendPasswordEmail`](../../method/account.resendPasswordEmail/README.md) , [`help.editUserInfo`](../../method/help.editUserInfo/README.md) , [`help.getSupportName`](../../method/help.getSupportName/README.md) , [`help.getUserInfo`](../../method/help.getUserInfo/README.md)

## Constructors `+4 ~3`

### Added 4

```diff
+ help.supportName#8c05f1c9 name:string = help.SupportName;
+ help.userInfo#1eb3758 message:string entities:Vector<MessageEntity> author:string date:int = help.UserInfo;
+ help.userInfoEmpty#f3ae2eed = help.UserInfo;
+ textAnchor#35553762 text:RichText name:string = RichText;
```

[`help.supportName`](../../constructor/help.supportName/README.md) , [`help.userInfo`](../../constructor/help.userInfo/README.md) , [`help.userInfoEmpty`](../../constructor/help.userInfoEmpty/README.md) , [`textAnchor`](../../constructor/textAnchor/README.md)

### Changed 3

```diff
- langPackLanguage#651b98d flags:# official:flags.0?true rtl:flags.2?true name:string native_name:string lang_code:string base_lang_code:flags.1?string plural_code:string strings_count:int translated_count:int = LangPackLanguage;
+ langPackLanguage#eeca5ce3 flags:# official:flags.0?true rtl:flags.2?true name:string native_name:string lang_code:string base_lang_code:flags.1?string plural_code:string strings_count:int translated_count:int translations_url:string = LangPackLanguage;
- page#f199a0a8 flags:# part:flags.0?true rtl:flags.1?true blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> = Page;
+ page#ae891bec flags:# part:flags.0?true rtl:flags.1?true url:string blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> = Page;
- pageRelatedArticle#f186f93c flags:# url:string webpage_id:long title:flags.0?string description:flags.1?string photo_id:flags.2?long = PageRelatedArticle;
+ pageRelatedArticle#b390dc08 flags:# url:string webpage_id:long title:flags.0?string description:flags.1?string photo_id:flags.2?long author:flags.3?string published_date:flags.4?int = PageRelatedArticle;
```

[`langPackLanguage`](../../constructor/langPackLanguage/README.md) , [`page`](../../constructor/page/README.md) , [`pageRelatedArticle`](../../constructor/pageRelatedArticle/README.md)

## Types `+2`

### Added 2

[`help.SupportName`](../../type/help.SupportName/README.md) , [`help.UserInfo`](../../type/help.UserInfo/README.md)
