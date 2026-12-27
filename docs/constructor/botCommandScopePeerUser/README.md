[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botCommandScopePeerUser

# botCommandScopePeerUser

The specified bot commands will be valid only for a specific user in the specified group or supergroup

```tl
botCommandScopePeerUser#a1321f3 peer:InputPeer user_id:InputUser = BotCommandScope;
```

* ID : `#0a1321f3`
* Schema : API , Layer 233
* Added : [Layer 130](../../layer/130/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botCommandScopePeerUser/](https://tl.liveproto.dev/constructor/botCommandScopePeerUser/)
* Telegram docs : [core.telegram.org/constructor/botCommandScopePeerUser](https://core.telegram.org/constructor/botCommandScopePeerUser)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user |

## Type

[`BotCommandScope`](../../type/BotCommandScope/README.md)

Other constructors of this type : [`botCommandScopeDefault`](../../constructor/botCommandScopeDefault/README.md) , [`botCommandScopeUsers`](../../constructor/botCommandScopeUsers/README.md) , [`botCommandScopeChats`](../../constructor/botCommandScopeChats/README.md) , [`botCommandScopeChatAdmins`](../../constructor/botCommandScopeChatAdmins/README.md) , [`botCommandScopePeer`](../../constructor/botCommandScopePeer/README.md) , [`botCommandScopePeerAdmins`](../../constructor/botCommandScopePeerAdmins/README.md)

## Related

[`botCommandScopePeer`](../../constructor/botCommandScopePeer/README.md) , [`botCommandScopeUsers`](../../constructor/botCommandScopeUsers/README.md) , [`botCommandScopePeerAdmins`](../../constructor/botCommandScopePeerAdmins/README.md) , [`botCommandScopeChats`](../../constructor/botCommandScopeChats/README.md) , [`botCommandScopeDefault`](../../constructor/botCommandScopeDefault/README.md) , [`botCommandScopeChatAdmins`](../../constructor/botCommandScopeChatAdmins/README.md) , [`botCommand`](../../constructor/botCommand/README.md) , [`peerUser`](../../constructor/peerUser/README.md)

## Layer history

* [Layer 130](../../layer/130/README.md) : Added
