[Overview](../../README.md) / [Layers](../../layers.md) / Layer 25

# Layer 25

Compared with layer 24

* Date : 2015-03-19
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/1f7e39e184e0df2097bd42f772c4f58343c57980/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 24](../../layer/24/README.md)
* Next : [Layer 26](../../layer/26/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/25/](https://tl.liveproto.dev/layer/25/)

Layer 24 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `~2`

### Changed 2

```diff
- messages.sendMedia#a3c85d76 peer:InputPeer media:InputMedia random_id:long = messages.StatedMessage;
+ messages.sendMedia#fcee7fc0 peer:InputPeer reply_to_msg_id:int media:InputMedia random_id:long = messages.StatedMessage;
- messages.sendMessage#4cde0aab peer:InputPeer message:string random_id:long = messages.SentMessage;
+ messages.sendMessage#1ca852a1 peer:InputPeer reply_to_msg_id:int message:string random_id:long = messages.SentMessage;
```

[`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md)

## Constructors `~4 -1`

### Changed 4

```diff
- documentAttributeSticker#fb0a5727 = DocumentAttribute;
+ documentAttributeSticker#994c9882 alt:string = DocumentAttribute;
- message#567699b3 flags:int id:int from_id:int to_id:Peer date:int message:string media:MessageMedia = Message;
+ message#a7ab1991 flags:# unread:flags.0?true out:flags.1?true mentioned:flags.4?true id:int from_id:int to_id:Peer fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int date:int message:string media:MessageMedia = Message;
- updateShortChatMessage#20e85ded id:int from_id:int chat_id:int message:string pts:int pts_count:int date:int = Updates;
+ updateShortChatMessage#52238b3c flags:# unread:flags.0?true out:flags.1?true mentioned:flags.4?true id:int from_id:int chat_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int = Updates;
- updateShortMessage#b87da3b1 id:int from_id:int message:string pts:int pts_count:int date:int = Updates;
+ updateShortMessage#ed5c2127 flags:# unread:flags.0?true out:flags.1?true mentioned:flags.4?true id:int user_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int = Updates;
```

[`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`message`](../../constructor/message/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md)

### Removed 1

```diff
- messageForwarded#a367e716 flags:int id:int fwd_from_id:int fwd_date:int from_id:int to_id:Peer date:int message:string media:MessageMedia = Message;
```
