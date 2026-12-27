[Overview](../../README.md) / [Types](../../types.md) / [channels](../../types.md#channels) / AdminLogResults

# channels.AdminLogResults

Admin log events

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/channels.AdminLogResults/](https://tl.liveproto.dev/type/channels.AdminLogResults/)
* Telegram docs : [core.telegram.org/type/channels.AdminLogResults](https://core.telegram.org/type/channels.AdminLogResults)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channels.adminLogResults`](../../constructor/channels.adminLogResults/README.md) | `#ed8af74d` | Admin log events |

## Signature

```tl
channels.adminLogResults#ed8af74d events:Vector<ChannelAdminLogEvent> chats:Vector<Chat> users:Vector<User> = channels.AdminLogResults;
```

## Used by

### Returned by 1

[`channels.getAdminLog`](../../method/channels.getAdminLog/README.md)

## Layer history

* [Layer 68](../../layer/68/README.md) : Added
