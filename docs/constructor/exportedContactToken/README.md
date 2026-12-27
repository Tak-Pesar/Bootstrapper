[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / exportedContactToken

# exportedContactToken

Describes a temporary profile link

```tl
exportedContactToken#41bf109b url:string expires:int = ExportedContactToken;
```

* ID : `#41bf109b`
* Schema : API , Layer 233
* Added : [Layer 150](../../layer/150/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/exportedContactToken/](https://tl.liveproto.dev/constructor/exportedContactToken/)
* Telegram docs : [core.telegram.org/constructor/exportedContactToken](https://core.telegram.org/constructor/exportedContactToken)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | The temporary profile link |
| `expires` | `int` | Required | Its expiration date |

## Type

[`ExportedContactToken`](../../type/ExportedContactToken/README.md)

## Related

[`exportedNoPaidMessagesToken`](../../constructor/exportedNoPaidMessagesToken/README.md) , [`contact`](../../constructor/contact/README.md) , [`contactBirthday`](../../constructor/contactBirthday/README.md) , [`contactStatus`](../../constructor/contactStatus/README.md) , [`importedContact`](../../constructor/importedContact/README.md) , [`popularContact`](../../constructor/popularContact/README.md) , [`channelParticipantsContacts`](../../constructor/channelParticipantsContacts/README.md) , [`chatInviteExported`](../../constructor/chatInviteExported/README.md)

## Layer history

* [Layer 150](../../layer/150/README.md) : Added
