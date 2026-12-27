[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / businessLocation

# businessLocation

Represents the location of a Telegram Business

```tl
businessLocation#ac5c1af7 flags:# geo_point:flags.0?GeoPoint address:string = BusinessLocation;
```

* ID : `#ac5c1af7`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/businessLocation/](https://tl.liveproto.dev/constructor/businessLocation/)
* Telegram docs : [core.telegram.org/constructor/businessLocation](https://core.telegram.org/constructor/businessLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `geo_point` | [`GeoPoint`](../../type/GeoPoint/README.md) | Optional `flags.0` | Geographical coordinates (optional) |
| `address` | `string` | Required | Textual description of the address (mandatory) |

## Type

[`BusinessLocation`](../../type/BusinessLocation/README.md)

## Related

[`businessIntro`](../../constructor/businessIntro/README.md) , [`businessRecipients`](../../constructor/businessRecipients/README.md) , [`channelLocation`](../../constructor/channelLocation/README.md) , [`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) , [`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`businessBotRecipients`](../../constructor/businessBotRecipients/README.md) , [`businessBotRights`](../../constructor/businessBotRights/README.md) , [`businessChatLink`](../../constructor/businessChatLink/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
