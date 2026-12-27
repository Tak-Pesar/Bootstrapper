[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageMediaContact

# messageMediaContact

Attached contact

```tl
messageMediaContact#70322949 phone_number:string first_name:string last_name:string vcard:string user_id:long = MessageMedia;
```

* ID : `#70322949`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageMediaContact/](https://tl.liveproto.dev/constructor/messageMediaContact/)
* Telegram docs : [core.telegram.org/constructor/messageMediaContact](https://core.telegram.org/constructor/messageMediaContact)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_number` | `string` | Required | Phone number |
| `first_name` | `string` | Required | Contact's first name |
| `last_name` | `string` | Required | Contact's last name |
| `vcard` | `string` | Required | VCARD of contact |
| `user_id` | `long` | Required | User identifier or 0, if the user with the given phone number is not registered |

## Type

[`MessageMedia`](../../type/MessageMedia/README.md)

Other constructors of this type : [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md) , [`messageMediaWidget`](../../constructor/messageMediaWidget/README.md)

## Related

[`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 82](../../layer/82/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
