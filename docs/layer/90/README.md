[Overview](../../README.md) / [Layers](../../layers.md) / Layer 90

# Layer 90

Compared with layer 89

* Date : 2018-12-17
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/7960706e60940dd4b52e302f10de697da0dff063/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 89](../../layer/89/README.md)
* Next : [Layer 91](../../layer/91/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/90/](https://tl.liveproto.dev/layer/90/)

## Methods `+4 -2`

### Added 4

```diff
+ account.getContactSignUpNotification#9f07c728 = Bool;
+ account.getNotifyExceptions#53577479 flags:# compare_sound:flags.1?true peer:flags.0?InputNotifyPeer = Updates;
+ account.setContactSignUpNotification#cff43f61 silent:Bool = Bool;
+ help.getAppConfig#98914110 = JSONValue;
```

[`account.getContactSignUpNotification`](../../method/account.getContactSignUpNotification/README.md) , [`account.getNotifyExceptions`](../../method/account.getNotifyExceptions/README.md) , [`account.setContactSignUpNotification`](../../method/account.setContactSignUpNotification/README.md) , [`help.getAppConfig`](../../method/help.getAppConfig/README.md)

### Removed 2

```diff
- contacts.exportCard#84e53737 = Vector<int>;
- contacts.importCard#4fe196fe export_card:Vector<int> = User;
```

## Constructors `+9 ~3 -1`

### Added 9

```diff
+ inputReportReasonChildAbuse#adf44ee3 = ReportReason;
+ jsonArray#f7444763 value:Vector<JSONValue> = JSONValue;
+ jsonBool#c7345e6a value:Bool = JSONValue;
+ jsonNull#3f6d7b68 = JSONValue;
+ jsonNumber#2be0dfa4 value:double = JSONValue;
+ jsonObject#99c1d49d value:Vector<JSONObjectValue> = JSONValue;
+ jsonObjectValue#c0de1bd9 key:string value:JSONValue = JSONObjectValue;
+ jsonString#b71e767a value:string = JSONValue;
+ messageActionContactSignUp#70ef8294 flags:# silent:flags.0?true = MessageAction;
```

[`inputReportReasonChildAbuse`](../../constructor/inputReportReasonChildAbuse/README.md) , [`jsonArray`](../../constructor/jsonArray/README.md) , [`jsonBool`](../../constructor/jsonBool/README.md) , [`jsonNull`](../../constructor/jsonNull/README.md) , [`jsonNumber`](../../constructor/jsonNumber/README.md) , [`jsonObject`](../../constructor/jsonObject/README.md) , [`jsonObjectValue`](../../constructor/jsonObjectValue/README.md) , [`jsonString`](../../constructor/jsonString/README.md) , [`messageActionContactSignUp`](../../constructor/messageActionContactSignUp/README.md)

### Changed 3

```diff
- inputAppEvent#770656a8 time:double type:string peer:long data:string = InputAppEvent;
+ inputAppEvent#1d1b1245 time:double type:string peer:long data:JSONValue = InputAppEvent;
- langPackLanguage#eeca5ce3 flags:# official:flags.0?true rtl:flags.2?true name:string native_name:string lang_code:string base_lang_code:flags.1?string plural_code:string strings_count:int translated_count:int translations_url:string = LangPackLanguage;
+ langPackLanguage#eeca5ce3 flags:# official:flags.0?true rtl:flags.2?true beta:flags.3?true name:string native_name:string lang_code:string base_lang_code:flags.1?string plural_code:string strings_count:int translated_count:int translations_url:string = LangPackLanguage;
- page#ae891bec flags:# part:flags.0?true rtl:flags.1?true url:string blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> = Page;
+ page#ae891bec flags:# part:flags.0?true rtl:flags.1?true v2:flags.2?true url:string blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> = Page;
```

[`inputAppEvent`](../../constructor/inputAppEvent/README.md) , [`langPackLanguage`](../../constructor/langPackLanguage/README.md) , [`page`](../../constructor/page/README.md)

### Removed 1

```diff
- updateContactRegistered#2575bbb9 user_id:int date:int = Update;
```

## Types `+2`

### Added 2

[`JSONObjectValue`](../../type/JSONObjectValue/README.md) , [`JSONValue`](../../type/JSONValue/README.md)
