[Overview](../../README.md) / [Layers](../../layers.md) / Layer 34

# Layer 34

Compared with layer 33

* Date : 2015-08-14
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a95822b2eceaa2818d231c8c47e6badc86403dad/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 33](../../layer/33/README.md)
* Next : [Layer 36](../../layer/36/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/34/](https://tl.liveproto.dev/layer/34/)

## Methods `~1`

### Changed 1

```diff
- messages.sendMessage#fc55e6b5 flags:# peer:InputPeer reply_to_msg_id:flags.0?int message:string random_id:long reply_markup:flags.2?ReplyMarkup = messages.SentMessage;
+ messages.sendMessage#df12390 flags:# peer:InputPeer reply_to_msg_id:flags.0?int message:string random_id:long reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> = messages.SentMessage;
```

[`messages.sendMessage`](../../method/messages.sendMessage/README.md)

## Constructors `+11 ~4 -1`

### Added 11

```diff
+ messageEntityBold#bd610bc9 offset:int length:int = MessageEntity;
+ messageEntityBotCommand#6cef8ac7 offset:int length:int = MessageEntity;
+ messageEntityCode#28a20571 offset:int length:int = MessageEntity;
+ messageEntityEmail#64e475c2 offset:int length:int = MessageEntity;
+ messageEntityHashtag#6f635b0d offset:int length:int = MessageEntity;
+ messageEntityItalic#826f8b60 offset:int length:int = MessageEntity;
+ messageEntityMention#fa04579d offset:int length:int = MessageEntity;
+ messageEntityPre#73924be0 offset:int length:int language:string = MessageEntity;
+ messageEntityTextUrl#76a6d327 offset:int length:int url:string = MessageEntity;
+ messageEntityUnknown#bb92ba95 offset:int length:int = MessageEntity;
+ messageEntityUrl#6ed02538 offset:int length:int = MessageEntity;
```

[`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityBotCommand`](../../constructor/messageEntityBotCommand/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md) , [`messageEntityItalic`](../../constructor/messageEntityItalic/README.md) , [`messageEntityMention`](../../constructor/messageEntityMention/README.md) , [`messageEntityPre`](../../constructor/messageEntityPre/README.md) , [`messageEntityTextUrl`](../../constructor/messageEntityTextUrl/README.md) , [`messageEntityUnknown`](../../constructor/messageEntityUnknown/README.md) , [`messageEntityUrl`](../../constructor/messageEntityUrl/README.md)

### Changed 4

```diff
- message#c3060325 flags:# id:int from_id:int to_id:Peer fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int date:int message:string media:MessageMedia reply_markup:flags.6?ReplyMarkup = Message;
+ message#f07814c8 flags:# id:int from_id:int to_id:Peer fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int date:int message:string media:MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> = Message;
- messages.sentMessage#4c3d47f3 id:int date:int media:MessageMedia pts:int pts_count:int = messages.SentMessage;
+ messages.sentMessage#8a99d8e0 id:int date:int media:MessageMedia entities:Vector<MessageEntity> pts:int pts_count:int = messages.SentMessage;
- updateShortChatMessage#52238b3c flags:# id:int from_id:int chat_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int = Updates;
+ updateShortChatMessage#f9409b3d flags:# id:int from_id:int chat_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int entities:flags.7?Vector<MessageEntity> = Updates;
- updateShortMessage#ed5c2127 flags:# id:int user_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int = Updates;
+ updateShortMessage#3f32d858 flags:# id:int user_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int entities:flags.7?Vector<MessageEntity> = Updates;
```

[`message`](../../constructor/message/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md)

### Removed 1

```diff
- messages.messageEmpty#3f4e0648 = messages.Message;
```

## Types `+1 -1`

### Added 1

[`MessageEntity`](../../type/MessageEntity/README.md)

### Removed 1

`messages.Message`
