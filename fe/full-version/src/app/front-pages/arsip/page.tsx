"use client"
// MUI Imports
import Typography from '@mui/material/Typography'
import Button from '@mui/material/Button'

// Third-party Imports
import classnames from 'classnames'
import Grid from '@mui/material/Grid2'
// Styles Imports
import frontCommonStyles from '@views/front-pages/styles.module.css'
import KnowledgeBase from '@/views/front-pages/help-center/KnowledgeBase'
import { Card, CardActions, CardContent, CardHeader, Collapse, Divider, Grid2, IconButton } from '@mui/material'
import CardNaskah from './CardNaskah'
import kategories from "./kategories.json"
import { useState } from 'react'
import SearchPanelTable from './SearchPanelTable'
import GoogleSearchBar from './GoogleSearchBar'
import api from '@/utils/axios'

const DisplayPanel = function () {
    return <Card>
        <CardHeader title="Hasil"></CardHeader>
        <CardContent>
            <Grid container spacing={6}>
                <CardNaskah />
                <CardNaskah />
                <CardNaskah />
                <CardNaskah />
            </Grid>
        </CardContent>
    </Card>
}
export default function Page() {
    const [selectedKategories, setSelectedKategories] = useState([])
    
    const handleSearch = async function (key) {
        try {
            console.log("search...");
            console.log(process.env.NEXT_PUBLIC_API_URL);
            console.log(process.env);
            const res = await api.get("search", {
                params: {
                    q: key,
                    kategories: selectedKategories
                }
            });
        } catch (err) {
            console.error(err)
        }

    }
    return <><section
        className={classnames(
            'flex flex-col justify-center items-center gap-2 md:plb-[20px] plb-[20px]',
            frontCommonStyles.layoutSpacing
        )}
    >
        <Typography variant='h4' className='text-center'>
            Still need help?
        </Typography>
        <Typography className='text-center'>
            Our specialists are always happy to help. Contact us during standard business hours or email us 24/7, and
            we&apos;ll get back to you.
        </Typography>
        <div className='flex flex-wrap w-full items-center justify-center gap-2'>
            <GoogleSearchBar handleSearch={handleSearch} />
        </div>
    </section>
        <section className={classnames('flex flex-col gap-2 md:plb-[20px] plb-[20px]', frontCommonStyles.layoutSpacing)}>

            <Grid container spacing={6}>
                <Grid size={{ xs: 12, lg: 4 }}>
                    <SearchPanelTable setSelectedKategories={setSelectedKategories}></SearchPanelTable>
                </Grid>
                <Grid size={{ xs: 12, lg: 8 }}>
                    {JSON.stringify(selectedKategories)}
                    <DisplayPanel />
                </Grid>
            </Grid></section></>
}