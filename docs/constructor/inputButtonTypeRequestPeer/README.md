[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputButtonTypeRequestPeer

# inputButtonTypeRequestPeer

```tl
inputButtonTypeRequestPeer#3fe268fe flags:# name_requested:flags.0?true username_requested:flags.1?true photo_requested:flags.2?true button_id:int peer_type:RequestPeerType max_quantity:int = ButtonType;
```

* ID : `#3fe268fe`
* Schema : API , Layer 233
* Added : [Layer 229](../../layer/229/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputButtonTypeRequestPeer/](https://tl.liveproto.dev/constructor/inputButtonTypeRequestPeer/)
* Telegram docs : [core.telegram.org/constructor/inputButtonTypeRequestPeer](https://core.telegram.org/constructor/inputButtonTypeRequestPeer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `name_requested` | `true` | Flag `flags.0` |  |
| `username_requested` | `true` | Flag `flags.1` |  |
| `photo_requested` | `true` | Flag `flags.2` |  |
| `button_id` | `int` | Required |  |
| `peer_type` | [`RequestPeerType`](../../type/RequestPeerType/README.md) | Required |  |
| `max_quantity` | `int` | Required |  |

## Type

[`ButtonType`](../../type/ButtonType/README.md)

Other constructors of this type : [`buttonTypeDefault`](../../constructor/buttonTypeDefault/README.md) , [`buttonTypeRequestPhone`](../../constructor/buttonTypeRequestPhone/README.md) , [`buttonTypeRequestGeoLocation`](../../constructor/buttonTypeRequestGeoLocation/README.md) , [`buttonTypeRequestPoll`](../../constructor/buttonTypeRequestPoll/README.md) , [`buttonTypeRequestPeer`](../../constructor/buttonTypeRequestPeer/README.md) , [`buttonTypeSimpleWebView`](../../constructor/buttonTypeSimpleWebView/README.md)

## Related

[`buttonTypeRequestPeer`](../../constructor/buttonTypeRequestPeer/README.md) , [`inputInlineButtonTypeUrlAuth`](../../constructor/inputInlineButtonTypeUrlAuth/README.md) , [`inputInlineButtonTypeUserProfile`](../../constructor/inputInlineButtonTypeUserProfile/README.md) , [`buttonTypeRequestPhone`](../../constructor/buttonTypeRequestPhone/README.md) , [`buttonTypeRequestPoll`](../../constructor/buttonTypeRequestPoll/README.md) , [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md) , [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Added
