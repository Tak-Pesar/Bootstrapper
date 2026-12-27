[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ButtonType

# ButtonType

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ButtonType/](https://tl.liveproto.dev/type/ButtonType/)
* Telegram docs : [core.telegram.org/type/ButtonType](https://core.telegram.org/type/ButtonType)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`buttonTypeDefault`](../../constructor/buttonTypeDefault/README.md) | `#c9dd90e9` |  |
| [`buttonTypeRequestPhone`](../../constructor/buttonTypeRequestPhone/README.md) | `#df3d36f9` |  |
| [`buttonTypeRequestGeoLocation`](../../constructor/buttonTypeRequestGeoLocation/README.md) | `#9beee140` |  |
| [`buttonTypeRequestPoll`](../../constructor/buttonTypeRequestPoll/README.md) | `#aacfff84` |  |
| [`buttonTypeRequestPeer`](../../constructor/buttonTypeRequestPeer/README.md) | `#4f58a237` |  |
| [`inputButtonTypeRequestPeer`](../../constructor/inputButtonTypeRequestPeer/README.md) | `#3fe268fe` |  |
| [`buttonTypeSimpleWebView`](../../constructor/buttonTypeSimpleWebView/README.md) | `#c01a597a` |  |

## Signature

```tl
buttonTypeDefault#c9dd90e9 = ButtonType;
buttonTypeRequestPhone#df3d36f9 = ButtonType;
buttonTypeRequestGeoLocation#9beee140 = ButtonType;
buttonTypeRequestPoll#aacfff84 flags:# quiz:flags.0?Bool = ButtonType;
buttonTypeRequestPeer#4f58a237 flags:# button_id:int peer_type:RequestPeerType max_quantity:int = ButtonType;
inputButtonTypeRequestPeer#3fe268fe flags:# name_requested:flags.0?true username_requested:flags.1?true photo_requested:flags.2?true button_id:int peer_type:RequestPeerType max_quantity:int = ButtonType;
buttonTypeSimpleWebView#c01a597a url:string = ButtonType;
```

## Used by

### Contained in 1

[`keyboardButton`](../../constructor/keyboardButton/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Added
