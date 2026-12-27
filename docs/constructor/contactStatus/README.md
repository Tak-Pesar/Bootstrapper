[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / contactStatus

# contactStatus

Contact status: online / offline

```tl
contactStatus#16d9703b user_id:long status:UserStatus = ContactStatus;
```

* ID : `#16d9703b`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/contactStatus/](https://tl.liveproto.dev/constructor/contactStatus/)
* Telegram docs : [core.telegram.org/constructor/contactStatus](https://core.telegram.org/constructor/contactStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | `long` | Required | User identifier |
| `status` | [`UserStatus`](../../type/UserStatus/README.md) | Required | Online status |

## Type

[`ContactStatus`](../../type/ContactStatus/README.md)

## Related

[`contact`](../../constructor/contact/README.md) , [`contactBirthday`](../../constructor/contactBirthday/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`importedContact`](../../constructor/importedContact/README.md) , [`popularContact`](../../constructor/popularContact/README.md) , [`channelParticipantsContacts`](../../constructor/channelParticipantsContacts/README.md) , [`emojiStatusCollectible`](../../constructor/emojiStatusCollectible/README.md) , [`emojiStatusEmpty`](../../constructor/emojiStatusEmpty/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 19](../../layer/19/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
