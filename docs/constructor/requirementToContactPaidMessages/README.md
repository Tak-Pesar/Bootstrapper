[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / requirementToContactPaidMessages

# requirementToContactPaidMessages

This user requires us to pay the specified amount of Telegram Stars to send them a message, see here for the full flow

```tl
requirementToContactPaidMessages#b4f67e93 stars_amount:long = RequirementToContact;
```

* ID : `#b4f67e93`
* Schema : API , Layer 233
* Added : [Layer 200](../../layer/200/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/requirementToContactPaidMessages/](https://tl.liveproto.dev/constructor/requirementToContactPaidMessages/)
* Telegram docs : [core.telegram.org/constructor/requirementToContactPaidMessages](https://core.telegram.org/constructor/requirementToContactPaidMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stars_amount` | `long` | Required | The required amount of Telegram Stars |

## Type

[`RequirementToContact`](../../type/RequirementToContact/README.md)

Other constructors of this type : [`requirementToContactEmpty`](../../constructor/requirementToContactEmpty/README.md) , [`requirementToContactPremium`](../../constructor/requirementToContactPremium/README.md)

## Related

[`requirementToContactEmpty`](../../constructor/requirementToContactEmpty/README.md) , [`requirementToContactPremium`](../../constructor/requirementToContactPremium/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`inputMessagesFilterContacts`](../../constructor/inputMessagesFilterContacts/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`exportedNoPaidMessagesToken`](../../constructor/exportedNoPaidMessagesToken/README.md) , [`messageActionContactSignUp`](../../constructor/messageActionContactSignUp/README.md)

## Layer history

* [Layer 200](../../layer/200/README.md) : Added
