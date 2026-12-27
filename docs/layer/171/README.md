[Overview](../../README.md) / [Layers](../../layers.md) / Layer 171

# Layer 171

Compared with layer 170

* Date : 2024-01-16
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0faf801de7853ff7a3270e6e4bf3ce23c255d6b7/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 170](../../layer/170/README.md)
* Next : [Layer 172](../../layer/172/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/171/](https://tl.liveproto.dev/layer/171/)

## Methods `+3 ~1`

### Added 3

```diff
+ messages.getDefaultTagReactions#bdf93428 hash:long = messages.Reactions;
+ messages.getSavedReactionTags#761ddacf hash:long = messages.SavedReactionTags;
+ messages.updateSavedReactionTag#60297dec flags:# reaction:Reaction title:flags.0?string = Bool;
```

[`messages.getDefaultTagReactions`](../../method/messages.getDefaultTagReactions/README.md) , [`messages.getSavedReactionTags`](../../method/messages.getSavedReactionTags/README.md) , [`messages.updateSavedReactionTag`](../../method/messages.updateSavedReactionTag/README.md)

### Changed 1

```diff
- messages.search#a7b4e929 flags:# peer:InputPeer q:string from_id:flags.0?InputPeer saved_peer_id:flags.2?InputPeer top_msg_id:flags.1?int filter:MessagesFilter min_date:int max_date:int offset_id:int add_offset:int limit:int max_id:int min_id:int hash:long = messages.Messages;
+ messages.search#29ee847a flags:# peer:InputPeer q:string from_id:flags.0?InputPeer saved_peer_id:flags.2?InputPeer saved_reaction:flags.3?Vector<Reaction> top_msg_id:flags.1?int filter:MessagesFilter min_date:int max_date:int offset_id:int add_offset:int limit:int max_id:int min_id:int hash:long = messages.Messages;
```

[`messages.search`](../../method/messages.search/README.md)

## Constructors `+4 ~1`

### Added 4

```diff
+ messages.savedReactionTags#3259950a tags:Vector<SavedReactionTag> hash:long = messages.SavedReactionTags;
+ messages.savedReactionTagsNotModified#889b59ef = messages.SavedReactionTags;
+ savedReactionTag#cb6ff828 flags:# reaction:Reaction title:flags.0?string count:int = SavedReactionTag;
+ updateSavedReactionTags#39c67432 = Update;
```

[`messages.savedReactionTags`](../../constructor/messages.savedReactionTags/README.md) , [`messages.savedReactionTagsNotModified`](../../constructor/messages.savedReactionTagsNotModified/README.md) , [`savedReactionTag`](../../constructor/savedReactionTag/README.md) , [`updateSavedReactionTags`](../../constructor/updateSavedReactionTags/README.md)

### Changed 1

```diff
- messageReactions#4f2b9479 flags:# min:flags.0?true can_see_list:flags.2?true results:Vector<ReactionCount> recent_reactions:flags.1?Vector<MessagePeerReaction> = MessageReactions;
+ messageReactions#4f2b9479 flags:# min:flags.0?true can_see_list:flags.2?true reactions_as_tags:flags.3?true results:Vector<ReactionCount> recent_reactions:flags.1?Vector<MessagePeerReaction> = MessageReactions;
```

[`messageReactions`](../../constructor/messageReactions/README.md)

## Types `+2`

### Added 2

[`messages.SavedReactionTags`](../../type/messages.SavedReactionTags/README.md) , [`SavedReactionTag`](../../type/SavedReactionTag/README.md)
