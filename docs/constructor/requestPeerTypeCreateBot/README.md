[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / requestPeerTypeCreateBot

# requestPeerTypeCreateBot

Used in a keyboardButtonRequestPeer by a manager bot to ask a user to create a new managed bot , see here for more info

```tl
requestPeerTypeCreateBot#3e81e078 flags:# bot_managed:flags.0?true suggested_name:flags.1?string suggested_username:flags.2?string = RequestPeerType;
```

* ID : `#3e81e078`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/requestPeerTypeCreateBot/](https://tl.liveproto.dev/constructor/requestPeerTypeCreateBot/)
* Telegram docs : [core.telegram.org/constructor/requestPeerTypeCreateBot](https://core.telegram.org/constructor/requestPeerTypeCreateBot)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `bot_managed` | `true` | Flag `flags.0` | If set, requests to create a managed bot; must always be set |
| `suggested_name` | `string` | Optional `flags.1` | If set, the name to pre-fill in the managed bot creation flow |
| `suggested_username` | `string` | Optional `flags.2` | If set, the username to pre-fill in the managed bot creation flow |

## Type

[`RequestPeerType`](../../type/RequestPeerType/README.md)

Other constructors of this type : [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md) , [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md)

## Related

[`attachMenuPeerTypeBotPM`](../../constructor/attachMenuPeerTypeBotPM/README.md) , [`inlineQueryPeerTypeBotPM`](../../constructor/inlineQueryPeerTypeBotPM/README.md) , [`attachMenuPeerTypeSameBotPM`](../../constructor/attachMenuPeerTypeSameBotPM/README.md) , [`inlineQueryPeerTypeSameBotPM`](../../constructor/inlineQueryPeerTypeSameBotPM/README.md) , [`buttonTypeRequestPeer`](../../constructor/buttonTypeRequestPeer/README.md) , [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md) , [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`requestPeerTypeUser`](../../constructor/requestPeerTypeUser/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
