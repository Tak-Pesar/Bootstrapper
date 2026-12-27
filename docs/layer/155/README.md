[Overview](../../README.md) / [Layers](../../layers.md) / Layer 155

# Layer 155

Compared with layer 154

* Date : 2023-03-12
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/7682ccf6a72d19e6395ac5db3dcd0ce4f36c0970/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 154](../../layer/154/README.md)
* Next : [Layer 156](../../layer/156/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/155/](https://tl.liveproto.dev/layer/155/)

## Constructors `+1 ~1`

### Added 1

```diff
+ updateGroupInvitePrivacyForbidden#ccf08ad6 user_id:long = Update;
```

### Changed 1

```diff
- messagePeerReaction#b156fe9c flags:# big:flags.0?true unread:flags.1?true peer_id:Peer reaction:Reaction = MessagePeerReaction;
+ messagePeerReaction#8c79b63c flags:# big:flags.0?true unread:flags.1?true peer_id:Peer date:int reaction:Reaction = MessagePeerReaction;
```

[`messagePeerReaction`](../../constructor/messagePeerReaction/README.md)
