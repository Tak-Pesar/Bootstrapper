[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / buttonTypeRequestPeer

# buttonTypeRequestPeer

```tl
buttonTypeRequestPeer#4f58a237 flags:# button_id:int peer_type:RequestPeerType max_quantity:int = ButtonType;
```

* ID : `#4f58a237`
* Schema : API , Layer 233
* Added : [Layer 229](../../layer/229/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/buttonTypeRequestPeer/](https://tl.liveproto.dev/constructor/buttonTypeRequestPeer/)
* Telegram docs : [core.telegram.org/constructor/buttonTypeRequestPeer](https://core.telegram.org/constructor/buttonTypeRequestPeer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `button_id` | `int` | Required |  |
| `peer_type` | [`RequestPeerType`](../../type/RequestPeerType/README.md) | Required |  |
| `max_quantity` | `int` | Required |  |

## Type

[`ButtonType`](../../type/ButtonType/README.md)

Other constructors of this type : [`buttonTypeDefault`](../../constructor/buttonTypeDefault/README.md) , [`buttonTypeRequestPhone`](../../constructor/buttonTypeRequestPhone/README.md) , [`buttonTypeRequestGeoLocation`](../../constructor/buttonTypeRequestGeoLocation/README.md) , [`buttonTypeRequestPoll`](../../constructor/buttonTypeRequestPoll/README.md) , [`inputButtonTypeRequestPeer`](../../constructor/inputButtonTypeRequestPeer/README.md) , [`buttonTypeSimpleWebView`](../../constructor/buttonTypeSimpleWebView/README.md)

## Related

[`inputButtonTypeRequestPeer`](../../constructor/inputButtonTypeRequestPeer/README.md) , [`buttonTypeRequestPhone`](../../constructor/buttonTypeRequestPhone/README.md) , [`buttonTypeRequestPoll`](../../constructor/buttonTypeRequestPoll/README.md) , [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md) , [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md) , [`buttonTypeRequestGeoLocation`](../../constructor/buttonTypeRequestGeoLocation/README.md) , [`requestPeerTypeCreateBot`](../../constructor/requestPeerTypeCreateBot/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Added
