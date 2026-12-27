[Overview](../../README.md) / [Layers](../../layers.md) / Layer 14

# Layer 14

Compared with layer 13

* Date : 2014-05-30
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/4221fe666f13f1d83c27c5f64e83d9bc8b3cfb51/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 13](../../layer/13/README.md)
* Next : [Layer 15](../../layer/15/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/14/](https://tl.liveproto.dev/layer/14/)

Layer 13 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+1 -1`

### Added 1

```diff
+ invokeWithLayer14#2b9b08fa {X:Type} query:!X = X;
```

### Removed 1

```diff
- invokeWithLayer13#427c8ea2 {X:Type} query:!X = X;
```

## Constructors `+6 ~1`

### Added 6

```diff
+ notifyAll#74d07c60 = NotifyPeer;
+ notifyChats#c007cec3 = NotifyPeer;
+ notifyPeer#9fd40bd8 peer:Peer = NotifyPeer;
+ notifyUsers#b4c83b4c = NotifyPeer;
+ updateNotifySettings#bec268ef peer:NotifyPeer notify_settings:PeerNotifySettings = Update;
+ updateUserBlocked#80ece81a user_id:int blocked:Bool = Update;
```

[`notifyChats`](../../constructor/notifyChats/README.md) , [`notifyPeer`](../../constructor/notifyPeer/README.md) , [`notifyUsers`](../../constructor/notifyUsers/README.md) , [`updateNotifySettings`](../../constructor/updateNotifySettings/README.md)

### Changed 1

```diff
- dialog#214a8cdf peer:Peer top_message:int unread_count:int = Dialog;
+ dialog#ab3a99ac peer:Peer top_message:int unread_count:int notify_settings:PeerNotifySettings = Dialog;
```

[`dialog`](../../constructor/dialog/README.md)

## Types `+1`

### Added 1

[`NotifyPeer`](../../type/NotifyPeer/README.md)
