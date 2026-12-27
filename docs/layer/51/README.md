[Overview](../../README.md) / [Layers](../../layers.md) / Layer 51

# Layer 51

Compared with layer 50

* Date : 2016-04-08
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ff839bd97872117a6daffc2005a94f51e325f274/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 50](../../layer/50/README.md)
* Next : [Layer 52](../../layer/52/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/51/](https://tl.liveproto.dev/layer/51/)

## Methods `+5 ~2 -2`

### Added 5

```diff
+ messages.editInlineBotMessage#130c2c85 flags:# no_webpage:flags.1?true id:InputBotInlineMessageID message:flags.11?string reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> = Bool;
+ messages.editMessage#ce91e4ca flags:# no_webpage:flags.1?true peer:InputPeer id:int message:flags.11?string reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> = Updates;
+ messages.getBotCallbackAnswer#a6e94f04 peer:InputPeer msg_id:int data:bytes = messages.BotCallbackAnswer;
+ messages.getMessageEditData#fda68d36 peer:InputPeer id:int = messages.MessageEditData;
+ messages.setBotCallbackAnswer#481c591a flags:# alert:flags.1?true query_id:long message:flags.0?string = Bool;
```

[`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`messages.getMessageEditData`](../../method/messages.getMessageEditData/README.md) , [`messages.setBotCallbackAnswer`](../../method/messages.setBotCallbackAnswer/README.md)

### Changed 2

```diff
- messages.getInlineBotResults#9324600d bot:InputUser query:string offset:string = messages.BotResults;
+ messages.getInlineBotResults#514e999d flags:# bot:InputUser peer:InputPeer geo_point:flags.0?InputGeoPoint query:string offset:string = messages.BotResults;
- messages.setInlineBotResults#3f23ec12 flags:# gallery:flags.0?true private:flags.1?true query_id:long results:Vector<InputBotInlineResult> cache_time:int next_offset:flags.2?string = Bool;
+ messages.setInlineBotResults#eb5ea206 flags:# gallery:flags.0?true private:flags.1?true query_id:long results:Vector<InputBotInlineResult> cache_time:int next_offset:flags.2?string switch_pm:flags.3?InlineBotSwitchPM = Bool;
```

[`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md)

### Removed 2

```diff
- channels.editMessage#dcda80ed flags:# no_webpage:flags.1?true channel:InputChannel id:int message:string entities:flags.3?Vector<MessageEntity> = Updates;
- channels.getMessageEditData#27ea3a28 channel:InputChannel id:int = channels.MessageEditData;
```

## Constructors `+22 ~8 -3`

### Added 22

```diff
+ botInlineMediaResult#17db940b flags:# id:string type:string photo:flags.0?Photo document:flags.1?Document title:flags.2?string description:flags.3?string send_message:BotInlineMessage = BotInlineResult;
+ botInlineMessageMediaContact#35edb4d4 flags:# phone_number:string first_name:string last_name:string reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
+ botInlineMessageMediaGeo#3a8fd8b8 flags:# geo:GeoPoint reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
+ botInlineMessageMediaVenue#4366232e flags:# geo:GeoPoint title:string address:string provider:string venue_id:string reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
+ inlineBotSwitchPM#3c20629f text:string start_param:string = InlineBotSwitchPM;
+ inputBotInlineMessageID#890c3d89 dc_id:int id:long access_hash:long = InputBotInlineMessageID;
+ inputBotInlineMessageMediaContact#2daf01a7 flags:# phone_number:string first_name:string last_name:string reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
+ inputBotInlineMessageMediaGeo#f4a59de1 flags:# geo_point:InputGeoPoint reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
+ inputBotInlineMessageMediaVenue#aaafadc8 flags:# geo_point:InputGeoPoint title:string address:string provider:string venue_id:string reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
+ inputBotInlineResultDocument#fff8fdc4 flags:# id:string type:string title:flags.1?string description:flags.2?string document:InputDocument send_message:InputBotInlineMessage = InputBotInlineResult;
+ inputBotInlineResultPhoto#a8d864a7 id:string type:string photo:InputPhoto send_message:InputBotInlineMessage = InputBotInlineResult;
+ keyboardButtonCallback#683a5e46 text:string data:bytes = KeyboardButton;
+ keyboardButtonRequestGeoLocation#fc796b3f text:string = KeyboardButton;
+ keyboardButtonRequestPhone#b16a6c29 text:string = KeyboardButton;
+ keyboardButtonSwitchInline#ea1b7a14 text:string query:string = KeyboardButton;
+ keyboardButtonUrl#258aff05 text:string url:string = KeyboardButton;
+ messages.botCallbackAnswer#1264f1c6 flags:# alert:flags.1?true message:flags.0?string = messages.BotCallbackAnswer;
+ messages.messageEditData#26b5dde6 flags:# caption:flags.0?true = messages.MessageEditData;
+ replyInlineMarkup#48a30254 rows:Vector<KeyboardButtonRow> = ReplyMarkup;
+ updateBotCallbackQuery#a68c688c query_id:long user_id:int peer:Peer msg_id:int data:bytes = Update;
+ updateEditMessage#e40370a3 message:Message pts:int pts_count:int = Update;
+ updateInlineBotCallbackQuery#2cbd95af query_id:long user_id:int msg_id:InputBotInlineMessageID data:bytes = Update;
```

[`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`inlineBotSwitchPM`](../../constructor/inlineBotSwitchPM/README.md) , [`inputBotInlineMessageID`](../../constructor/inputBotInlineMessageID/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputBotInlineResultDocument`](../../constructor/inputBotInlineResultDocument/README.md) , [`inputBotInlineResultPhoto`](../../constructor/inputBotInlineResultPhoto/README.md) , [`messages.botCallbackAnswer`](../../constructor/messages.botCallbackAnswer/README.md) , [`messages.messageEditData`](../../constructor/messages.messageEditData/README.md) , [`replyInlineMarkup`](../../constructor/replyInlineMarkup/README.md) , [`updateBotCallbackQuery`](../../constructor/updateBotCallbackQuery/README.md) , [`updateEditMessage`](../../constructor/updateEditMessage/README.md) , [`updateInlineBotCallbackQuery`](../../constructor/updateInlineBotCallbackQuery/README.md)

### Changed 8

```diff
- botInlineMessageMediaAuto#fc56e87d caption:string = BotInlineMessage;
+ botInlineMessageMediaAuto#a74b15b flags:# caption:string reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
- botInlineMessageText#a56197a9 flags:# no_webpage:flags.0?true message:string entities:flags.1?Vector<MessageEntity> = BotInlineMessage;
+ botInlineMessageText#8c7f65e2 flags:# no_webpage:flags.0?true message:string entities:flags.1?Vector<MessageEntity> reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
- inputBotInlineMessageMediaAuto#2e43e587 caption:string = InputBotInlineMessage;
+ inputBotInlineMessageMediaAuto#292fed13 flags:# caption:string reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
- inputBotInlineMessageText#adf0df71 flags:# no_webpage:flags.0?true message:string entities:flags.1?Vector<MessageEntity> = InputBotInlineMessage;
+ inputBotInlineMessageText#3dcd7a87 flags:# no_webpage:flags.0?true message:string entities:flags.1?Vector<MessageEntity> reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
- messages.botResults#1170b0a3 flags:# gallery:flags.0?true query_id:long next_offset:flags.1?string results:Vector<BotInlineResult> = messages.BotResults;
+ messages.botResults#256709a6 flags:# gallery:flags.0?true query_id:long next_offset:flags.1?string switch_pm:flags.2?InlineBotSwitchPM results:Vector<BotInlineResult> = messages.BotResults;
- updateBotInlineQuery#c01eea08 query_id:long user_id:int query:string offset:string = Update;
+ updateBotInlineQuery#54826690 flags:# query_id:long user_id:int query:string geo:flags.0?GeoPoint offset:string = Update;
- updateBotInlineSend#f69e113 user_id:int query:string id:string = Update;
+ updateBotInlineSend#e48f964 flags:# user_id:int query:string geo:flags.0?GeoPoint id:string msg_id:flags.1?InputBotInlineMessageID = Update;
- user#d10d979a flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true id:int access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?string bot_inline_placeholder:flags.19?string = User;
+ user#d10d979a flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true id:int access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?string bot_inline_placeholder:flags.19?string = User;
```

[`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageText`](../../constructor/botInlineMessageText/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md) , [`messages.botResults`](../../constructor/messages.botResults/README.md) , [`updateBotInlineQuery`](../../constructor/updateBotInlineQuery/README.md) , [`updateBotInlineSend`](../../constructor/updateBotInlineSend/README.md) , [`user`](../../constructor/user/README.md)

### Removed 3

```diff
- botInlineMediaResultDocument#f897d33e id:string type:string document:Document send_message:BotInlineMessage = BotInlineResult;
- botInlineMediaResultPhoto#c5528587 id:string type:string photo:Photo send_message:BotInlineMessage = BotInlineResult;
- channels.messageEditData#67e1255f flags:# caption:flags.0?true = channels.MessageEditData;
```

## Types `+4 -1`

### Added 4

[`InlineBotSwitchPM`](../../type/InlineBotSwitchPM/README.md) , [`InputBotInlineMessageID`](../../type/InputBotInlineMessageID/README.md) , [`messages.BotCallbackAnswer`](../../type/messages.BotCallbackAnswer/README.md) , [`messages.MessageEditData`](../../type/messages.MessageEditData/README.md)

### Removed 1

`channels.MessageEditData`
