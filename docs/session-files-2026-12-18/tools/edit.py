import sys
base='/private/tmp/claude-501/s/196992536052/scratchpad/small/'
def apply(i, edits):
    s=open(base+f'src/{i}.html',encoding='utf-8').read()
    for old,new in edits:
        n=s.count(old); assert n==1,(i,n,old[:60]); s=s.replace(old,new)
    open(base+f'out/{i}.html','w',encoding='utf-8').write(s)

P=lambda t:f'<!-- wp:paragraph --><p>{t}</p><!-- /wp:paragraph -->'
LI=lambda t:f'<!-- wp:list-item --><li>{t}</li><!-- /wp:list-item -->'

apply(111,[])
apply(119,[])
apply(112,[(P('A round-up of foundational spacing, color, typography, case-study writing, critique, and <a href="https://wugweb.com/services/experience">usability</a>-testing skills every UI/UX designer should build.'),'')])
apply(116,[(P('These are the Figma tips and tricks that save me the most time, day in and day out.'),'')])

intro118=P("Google's Material Design guidelines are packed with practical UI and UX advice. Material is inspired by the physical world, using surfaces, shadows and motion to help users understand how elements relate to one another. Here are the key takeaways, from material as metaphor and meaningful motion to colour roles, type scales and offline states.")
apply(118,[('<!-- wp:heading {"level":2,"anchor":"1-material-is-the-metaphor"} -->', intro118+'<!-- wp:heading {"level":2,"anchor":"1-material-is-the-metaphor"} -->')])

apply(127,[
 (P('Contrary to the notion of Adobe XD being "dead," it is more likely to evolve and adapt to the evolving landscape. By incorporating Figma\'s strengths, Adobe XD can leverage its existing user base, expand its capabilities, and deliver a compelling solution that caters to the needs of designers.'),
  P('Adobe XD is not "dead" in the sense of disappearing: it still works for existing users. But in maintenance mode it no longer receives new features, so it is unlikely to evolve or adapt to the changing landscape the way an actively developed tool would.')),
 (P("Adobe XD has come a long way since its inception, offering designers a powerful and feature-rich tool for design and prototyping. While the rise of competitors like Figma presents new challenges, Adobe XD's established presence and integration capabilities indicate a commitment to innovation and growth."),
  P("Adobe XD has come a long way since its inception, offering designers a powerful and feature-rich tool for design and prototyping. With the rise of Figma and XD now in maintenance mode, its established presence and Creative Cloud integration serve existing users rather than point to further growth.")),
 (P("The future of Adobe XD will likely involve leveraging Figma's strengths to enhance collaboration, integration, and other features. Rather than predicting its demise, we should anticipate an evolving design landscape where both Adobe XD and Figma continue to thrive, meeting the diverse needs of designers and contributing to the growth and advancement of the industry."),
  P("Existing XD projects will keep working, but teams planning for the long term should weigh the fact that XD no longer receives new features.")),
])

sec140=('<!-- wp:heading {"level":2,"anchor":"summary-of-the-work"} --><h2 class="wp-block-heading" id="summary-of-the-work">Summary of the Work</h2><!-- /wp:heading -->'
 +P('Starting from the client’s Excel sheet of sales data, the project worked through these steps:')
 +'<!-- wp:list --><ul class="wp-block-list">'
 +LI('Defined the scenarios the dashboard had to answer, from segment-wise sales for each month to 2014 sales by product.')
 +LI('Set two constraints up front: avoid data vomit, and design only with the charts available to the developers.')
 +LI('Followed IDEO’s design thinking approach, using a Lean UX persona (Rachel) and an empathy diagram to understand the user’s needs.')
 +LI('Grouped the categories into number-based and non-number-based, and mapped the relationships between them.')
 +LI('Added filters for Time, Segment and Country, a graph for Sales, Profits and Products, and Product and Segment leaderboards for the scenarios the main graph did not cover.')
 +LI('Turned the relationship research and a rough wireframe into a final prototype.')
 +'</ul><!-- /wp:list -->'
 +P('The case study ends at the prototype stage.'))
apply(140,[('<!-- wp:heading {"level":2,"anchor":"conclusion"} -->', sec140+'<!-- wp:heading {"level":2,"anchor":"conclusion"} -->')])

apply(161,[('alt="&#x27;Mind the Overlap&#x27; Venn diagram of product manager and UX designer responsibilities (Pendo)"','alt="Venn diagram of where product manager and UX designer responsibilities overlap"')])
print("ok")
