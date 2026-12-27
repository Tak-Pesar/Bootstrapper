[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / getMessageAuthor

# channels.getMessageAuthor

Can only be invoked by non-bot admins of a monoforum , obtains the original sender of a message sent by other monoforum admins to the monoforum, on behalf of the channel associated to the monoforum

```tl
channels.getMessageAuthor#ece2a0e6 channel:InputChannel id:int = User;
```

* ID : `#ece2a0e6`
* Schema : API , Layer 233
* Added : [Layer 204](../../layer/204/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.getMessageAuthor/](https://tl.liveproto.dev/method/channels.getMessageAuthor/)
* Telegram docs : [core.telegram.org/method/channels.getMessageAuthor](https://core.telegram.org/method/channels.getMessageAuthor)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | ID of the monoforum |
| `id` | `int` | Required | ID of the message sent by a monoforum admin |

## Result

[`User`](../../type/User/README.md)

Constructors that can be returned : [`userEmpty`](../../constructor/userEmpty/README.md) , [`user`](../../constructor/user/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Related

[`channels.getMessages`](../../method/channels.getMessages/README.md) , [`channels.deleteMessages`](../../method/channels.deleteMessages/README.md) , [`channels.exportMessageLink`](../../method/channels.exportMessageLink/README.md) , [`channels.readMessageContents`](../../method/channels.readMessageContents/README.md) , [`channels.restrictSponsoredMessages`](../../method/channels.restrictSponsoredMessages/README.md) , [`channels.updatePaidMessagesPrice`](../../method/channels.updatePaidMessagesPrice/README.md) , [`channels.toggleViewForumAsMessages`](../../method/channels.toggleViewForumAsMessages/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Added
