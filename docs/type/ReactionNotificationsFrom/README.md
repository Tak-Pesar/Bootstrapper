[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ReactionNotificationsFrom

# ReactionNotificationsFrom

Reaction notification settings

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ReactionNotificationsFrom/](https://tl.liveproto.dev/type/ReactionNotificationsFrom/)
* Telegram docs : [core.telegram.org/type/ReactionNotificationsFrom](https://core.telegram.org/type/ReactionNotificationsFrom)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`reactionNotificationsFromContacts`](../../constructor/reactionNotificationsFromContacts/README.md) | `#bac3a61a` | Receive notifications about reactions made only by our contacts |
| [`reactionNotificationsFromAll`](../../constructor/reactionNotificationsFromAll/README.md) | `#4b9e22a0` | Receive notifications about reactions made by any user |

## Signature

```tl
reactionNotificationsFromContacts#bac3a61a = ReactionNotificationsFrom;
reactionNotificationsFromAll#4b9e22a0 = ReactionNotificationsFrom;
```

## Used by

### Contained in 1

[`reactionsNotifySettings`](../../constructor/reactionsNotifySettings/README.md)

## Layer history

* [Layer 178](../../layer/178/README.md) : Added
