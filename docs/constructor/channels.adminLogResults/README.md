[Overview](../../README.md) / [Constructors](../../constructors.md) / [channels](../../constructors.md#channels) / adminLogResults

# channels.adminLogResults

Admin log events

```tl
channels.adminLogResults#ed8af74d events:Vector<ChannelAdminLogEvent> chats:Vector<Chat> users:Vector<User> = channels.AdminLogResults;
```

* ID : `#ed8af74d`
* Schema : API , Layer 233
* Added : [Layer 68](../../layer/68/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channels.adminLogResults/](https://tl.liveproto.dev/constructor/channels.adminLogResults/)
* Telegram docs : [core.telegram.org/constructor/channels.adminLogResults](https://core.telegram.org/constructor/channels.adminLogResults)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `events` | `Vector<`[`ChannelAdminLogEvent`](../../type/ChannelAdminLogEvent/README.md)`>` | Required | Admin log events |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in events |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in events |

## Type

[`channels.AdminLogResults`](../../type/channels.AdminLogResults/README.md)

## Related

[`channels.sponsoredMessageReportResultReported`](../../constructor/channels.sponsoredMessageReportResultReported/README.md) , [`channels.sponsoredMessageReportResultAdsHidden`](../../constructor/channels.sponsoredMessageReportResultAdsHidden/README.md) , [`channels.sponsoredMessageReportResultChooseOption`](../../constructor/channels.sponsoredMessageReportResultChooseOption/README.md)

## Layer history

* [Layer 68](../../layer/68/README.md) : Added
