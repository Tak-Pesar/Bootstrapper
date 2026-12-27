[Overview](../../README.md) / [Layers](../../layers.md) / Layer 31

# Layer 31

Compared with layer 30

* Date : 2015-06-22
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/607169cbda9fbe6f2c79413309306ee88854c6f1/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 30](../../layer/30/README.md)
* Next : [Layer 32](../../layer/32/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/31/](https://tl.liveproto.dev/layer/31/)

Layer 30 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+1 ~2`

### Added 1

```diff
+ messages.startBot#1b3e0ffc bot:InputUser chat_id:int random_id:long start_param:string = Updates;
```

[`messages.startBot`](../../method/messages.startBot/README.md)

### Changed 2

```diff
- messages.sendMedia#2d7923b1 flags:# peer:InputPeer reply_to_msg_id:flags.0?int media:InputMedia random_id:long = Updates;
+ messages.sendMedia#c8f16791 flags:# broadcast:flags.4?true peer:InputPeer reply_to_msg_id:flags.0?int media:InputMedia random_id:long reply_markup:flags.2?ReplyMarkup = Updates;
- messages.sendMessage#9add8f26 flags:# no_webpage:flags.1?true peer:InputPeer reply_to_msg_id:flags.0?int message:string random_id:long = messages.SentMessage;
+ messages.sendMessage#fc55e6b5 flags:# no_webpage:flags.1?true peer:InputPeer reply_to_msg_id:flags.0?int message:string random_id:long reply_markup:flags.2?ReplyMarkup = messages.SentMessage;
```

[`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md)

## Constructors `+9 ~4 -5`

### Added 9

```diff
+ botCommand#c27ac8c7 command:string description:string = BotCommand;
+ botInfo#9cf585d user_id:int version:int share_text:string description:string commands:Vector<BotCommand> = BotInfo;
+ botInfoEmpty#bb2e37ce = BotInfo;
+ keyboardButton#a2fa4880 text:string = KeyboardButton;
+ keyboardButtonRow#77608b83 buttons:Vector<KeyboardButton> = KeyboardButtonRow;
+ replyKeyboardForceReply#f4108aa0 flags:# single_use:flags.1?true selective:flags.2?true = ReplyMarkup;
+ replyKeyboardHide#a03e5b85 flags:# selective:flags.2?true = ReplyMarkup;
+ replyKeyboardMarkup#3502758c flags:# resize:flags.0?true single_use:flags.1?true selective:flags.2?true rows:Vector<KeyboardButtonRow> = ReplyMarkup;
+ user#22e49072 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true explicit_content:flags.18?true id:int access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int = User;
```

[`botCommand`](../../constructor/botCommand/README.md) , [`botInfo`](../../constructor/botInfo/README.md) , [`keyboardButton`](../../constructor/keyboardButton/README.md) , [`keyboardButtonRow`](../../constructor/keyboardButtonRow/README.md) , [`replyKeyboardForceReply`](../../constructor/replyKeyboardForceReply/README.md) , [`replyKeyboardHide`](../../constructor/replyKeyboardHide/README.md) , [`replyKeyboardMarkup`](../../constructor/replyKeyboardMarkup/README.md) , [`user`](../../constructor/user/README.md)

### Changed 4

```diff
- auth.authorization#f6b673a4 expires:int user:User = auth.Authorization;
+ auth.authorization#ff036af1 user:User = auth.Authorization;
- chatFull#cade0791 id:int participants:ChatParticipants chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite = ChatFull;
+ chatFull#2e02a614 id:int participants:ChatParticipants chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> = ChatFull;
- message#a7ab1991 flags:# unread:flags.0?true out:flags.1?true mentioned:flags.4?true id:int from_id:int to_id:Peer fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int date:int message:string media:MessageMedia = Message;
+ message#c3060325 flags:# unread:flags.0?true out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true id:int from_id:int to_id:Peer fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int date:int message:string media:MessageMedia reply_markup:flags.6?ReplyMarkup = Message;
- userFull#771095da user:User link:contacts.Link profile_photo:Photo notify_settings:PeerNotifySettings blocked:Bool real_first_name:string real_last_name:string = UserFull;
+ userFull#5a89ac5b user:User link:contacts.Link profile_photo:Photo notify_settings:PeerNotifySettings blocked:Bool bot_info:BotInfo = UserFull;
```

[`auth.authorization`](../../constructor/auth.authorization/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`message`](../../constructor/message/README.md) , [`userFull`](../../constructor/userFull/README.md)

### Removed 5

```diff
- userContact#cab35e18 id:int first_name:string last_name:string username:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
- userDeleted#d6016d7a id:int first_name:string last_name:string username:string = User;
- userForeign#75cf7a8 id:int first_name:string last_name:string username:string access_hash:long photo:UserProfilePhoto status:UserStatus = User;
- userRequest#d9ccc4ef id:int first_name:string last_name:string username:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
- userSelf#1c60e608 id:int first_name:string last_name:string username:string phone:string photo:UserProfilePhoto status:UserStatus = User;
```

## Types `+5`

### Added 5

[`BotCommand`](../../type/BotCommand/README.md) , [`BotInfo`](../../type/BotInfo/README.md) , [`KeyboardButton`](../../type/KeyboardButton/README.md) , [`KeyboardButtonRow`](../../type/KeyboardButtonRow/README.md) , [`ReplyMarkup`](../../type/ReplyMarkup/README.md)
