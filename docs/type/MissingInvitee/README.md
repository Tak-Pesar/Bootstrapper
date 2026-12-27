[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MissingInvitee

# MissingInvitee

Info about why a specific user could not be invited

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MissingInvitee/](https://tl.liveproto.dev/type/MissingInvitee/)
* Telegram docs : [core.telegram.org/type/MissingInvitee](https://core.telegram.org/type/MissingInvitee)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`missingInvitee`](../../constructor/missingInvitee/README.md) | `#628c9224` | Info about why a specific user could not be invited |

## Signature

```tl
missingInvitee#628c9224 flags:# premium_would_allow_invite:flags.0?true premium_required_for_pm:flags.1?true user_id:long = MissingInvitee;
```

## Used by

### Contained in 1

[`messages.invitedUsers`](../../constructor/messages.invitedUsers/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
