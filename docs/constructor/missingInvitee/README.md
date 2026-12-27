[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / missingInvitee

# missingInvitee

Info about why a specific user could not be invited

```tl
missingInvitee#628c9224 flags:# premium_would_allow_invite:flags.0?true premium_required_for_pm:flags.1?true user_id:long = MissingInvitee;
```

* ID : `#628c9224`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/missingInvitee/](https://tl.liveproto.dev/constructor/missingInvitee/)
* Telegram docs : [core.telegram.org/constructor/missingInvitee](https://core.telegram.org/constructor/missingInvitee)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `premium_would_allow_invite` | `true` | Flag `flags.0` | If set, we could not add the user only because the current account needs to purchase a Telegram Premium subscription to complete the operation |
| `premium_required_for_pm` | `true` | Flag `flags.1` | If set, we could not add the user because of their privacy settings, and additionally, the current account needs to purchase a Telegram Premium subscription to directly share an invite link with the user via a private message |
| `user_id` | `long` | Required | ID of the user. If neither of the flags below are set, we could not add the user because of their privacy settings, and we can create and directly share an invite link with them using a normal message, instead |

## Type

[`MissingInvitee`](../../type/MissingInvitee/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
