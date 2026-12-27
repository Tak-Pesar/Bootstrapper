[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelForbidden

# channelForbidden

Indicates a channel/supergroup we can't access because we were banned, or for some other reason

```tl
channelForbidden#17d493d5 flags:# broadcast:flags.5?true megagroup:flags.8?true monoforum:flags.10?true id:long access_hash:long title:string until_date:flags.16?int = Chat;
```

* ID : `#17d493d5`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelForbidden/](https://tl.liveproto.dev/constructor/channelForbidden/)
* Telegram docs : [core.telegram.org/constructor/channelForbidden](https://core.telegram.org/constructor/channelForbidden)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `broadcast` | `true` | Flag `flags.5` | Is this a channel |
| `megagroup` | `true` | Flag `flags.8` | Is this a supergroup |
| `monoforum` | `true` | Flag `flags.10` | If set, this is a monoforum |
| `id` | `long` | Required | Channel ID |
| `access_hash` | `long` | Required | Access hash |
| `title` | `string` | Required | Title |
| `until_date` | `int` | Optional `flags.16` | The ban is valid until the specified date |

## Type

[`Chat`](../../type/Chat/README.md)

Other constructors of this type : [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`channel`](../../constructor/channel/README.md) , [`communityForbidden`](../../constructor/communityForbidden/README.md) , [`community`](../../constructor/community/README.md)

## Related

[`channel`](../../constructor/channel/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`channelLocation`](../../constructor/channelLocation/README.md) , [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`communityForbidden`](../../constructor/communityForbidden/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md)

## Layer history

* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
