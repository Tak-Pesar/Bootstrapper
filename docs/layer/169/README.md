[Overview](../../README.md) / [Layers](../../layers.md) / Layer 169

# Layer 169

Compared with layer 168

* Date : 2023-12-22
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/41ae1f56ed7741d020c6e07d39e996bd54f776ed/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 168](../../layer/168/README.md)
* Next : [Layer 170](../../layer/170/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/169/](https://tl.liveproto.dev/layer/169/)

## Methods `+1 ~1`

### Added 1

```diff
+ account.getChannelDefaultEmojiStatuses#7727a7d5 hash:long = account.EmojiStatuses;
```

[`account.getChannelDefaultEmojiStatuses`](../../method/account.getChannelDefaultEmojiStatuses/README.md)

### Changed 1

```diff
- messages.sendBotRequestedPeer#fe38d01b peer:InputPeer msg_id:int button_id:int requested_peer:InputPeer = Updates;
+ messages.sendBotRequestedPeer#91b2d060 peer:InputPeer msg_id:int button_id:int requested_peers:Vector<InputPeer> = Updates;
```

[`messages.sendBotRequestedPeer`](../../method/messages.sendBotRequestedPeer/README.md)

## Constructors `+1 ~2`

### Added 1

```diff
+ inputStickerSetEmojiChannelDefaultStatuses#49748553 = InputStickerSet;
```

[`inputStickerSetEmojiChannelDefaultStatuses`](../../constructor/inputStickerSetEmojiChannelDefaultStatuses/README.md)

### Changed 2

```diff
- keyboardButtonRequestPeer#d0b468c text:string button_id:int peer_type:RequestPeerType = KeyboardButton;
+ keyboardButtonRequestPeer#53d7bfd8 text:string button_id:int peer_type:RequestPeerType max_quantity:int = KeyboardButton;
- messageActionRequestedPeer#fe77345d button_id:int peer:Peer = MessageAction;
+ messageActionRequestedPeer#31518e9b button_id:int peers:Vector<Peer> = MessageAction;
```

[`messageActionRequestedPeer`](../../constructor/messageActionRequestedPeer/README.md)
