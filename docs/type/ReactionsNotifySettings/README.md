[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ReactionsNotifySettings

# ReactionsNotifySettings

Reaction notification settings, see here for more info

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ReactionsNotifySettings/](https://tl.liveproto.dev/type/ReactionsNotifySettings/)
* Telegram docs : [core.telegram.org/type/ReactionsNotifySettings](https://core.telegram.org/type/ReactionsNotifySettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`reactionsNotifySettings`](../../constructor/reactionsNotifySettings/README.md) | `#71e4ea58` | Reaction notification settings, see here for more info |

## Signature

```tl
reactionsNotifySettings#71e4ea58 flags:# messages_notify_from:flags.0?ReactionNotificationsFrom stories_notify_from:flags.1?ReactionNotificationsFrom poll_votes_notify_from:flags.2?ReactionNotificationsFrom sound:NotificationSound show_previews:Bool = ReactionsNotifySettings;
```

## Used by

### Returned by 2

[`account.getReactionsNotifySettings`](../../method/account.getReactionsNotifySettings/README.md) , [`account.setReactionsNotifySettings`](../../method/account.setReactionsNotifySettings/README.md)

### Accepted by 1

[`account.setReactionsNotifySettings`](../../method/account.setReactionsNotifySettings/README.md)

## Layer history

* [Layer 178](../../layer/178/README.md) : Added
