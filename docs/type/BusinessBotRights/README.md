[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BusinessBotRights

# BusinessBotRights

Business bot rights

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BusinessBotRights/](https://tl.liveproto.dev/type/BusinessBotRights/)
* Telegram docs : [core.telegram.org/type/BusinessBotRights](https://core.telegram.org/type/BusinessBotRights)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`businessBotRights`](../../constructor/businessBotRights/README.md) | `#a0624cf7` | Business bot rights |

## Signature

```tl
businessBotRights#a0624cf7 flags:# reply:flags.0?true read_messages:flags.1?true delete_sent_messages:flags.2?true delete_received_messages:flags.3?true edit_name:flags.4?true edit_bio:flags.5?true edit_profile_photo:flags.6?true edit_username:flags.7?true view_gifts:flags.8?true sell_gifts:flags.9?true change_gift_settings:flags.10?true transfer_and_upgrade_gifts:flags.11?true transfer_stars:flags.12?true manage_stories:flags.13?true = BusinessBotRights;
```

## Used by

### Accepted by 1

[`account.updateConnectedBot`](../../method/account.updateConnectedBot/README.md)

### Contained in 2

[`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) , [`connectedBot`](../../constructor/connectedBot/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Added
