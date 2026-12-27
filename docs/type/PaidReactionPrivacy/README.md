[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PaidReactionPrivacy

# PaidReactionPrivacy

Paid reaction privacy settings

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PaidReactionPrivacy/](https://tl.liveproto.dev/type/PaidReactionPrivacy/)
* Telegram docs : [core.telegram.org/type/PaidReactionPrivacy](https://core.telegram.org/type/PaidReactionPrivacy)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`paidReactionPrivacyDefault`](../../constructor/paidReactionPrivacyDefault/README.md) | `#206ad49e` | Uses the default reaction privacy, set using messages.togglePaidReactionPrivacy |
| [`paidReactionPrivacyAnonymous`](../../constructor/paidReactionPrivacyAnonymous/README.md) | `#1f0c1ad9` | Send paid reactions anonymously |
| [`paidReactionPrivacyPeer`](../../constructor/paidReactionPrivacyPeer/README.md) | `#dc6cfcf0` | Send paid reactions as the specified peer, fetched using channels.getSendAs with the for\_paid\_reactions flag set |

## Signature

```tl
paidReactionPrivacyDefault#206ad49e = PaidReactionPrivacy;
paidReactionPrivacyAnonymous#1f0c1ad9 = PaidReactionPrivacy;
paidReactionPrivacyPeer#dc6cfcf0 peer:InputPeer = PaidReactionPrivacy;
```

## Used by

### Accepted by 2

[`messages.sendPaidReaction`](../../method/messages.sendPaidReaction/README.md) , [`messages.togglePaidReactionPrivacy`](../../method/messages.togglePaidReactionPrivacy/README.md)

### Contained in 1

[`updatePaidReactionPrivacy`](../../constructor/updatePaidReactionPrivacy/README.md)

## Layer history

* [Layer 199](../../layer/199/README.md) : Added
